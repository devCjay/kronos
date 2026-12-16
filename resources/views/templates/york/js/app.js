import './bootstrap';

const themeValue = (name, fallback) => {
    const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return value || fallback;
};

// Global Toast Notification using SweetAlert2 (CDN)
window.toastNotification = function (text, type = 'success') {
    let iconColor;
    let progressBarClass = 'bg-accent-orange'; // Default backup

    switch (type) {
        case 'success':
            iconColor = '#10b981'; // Emerald-500
            progressBarClass = 'bg-emerald-500';
            break;
        case 'error':
            iconColor = '#ef4444'; // Red-500
            progressBarClass = 'bg-red-500';
            break;
        case 'warning':
            iconColor = '#f59e0b'; // Amber-500
            progressBarClass = 'bg-amber-500';
            break;
        case 'info':
            iconColor = '#3b82f6'; // Blue-500
            progressBarClass = 'bg-amber-500';
            break;
        case 'question':
            iconColor = '#8b5cf6'; // Violet-500
            progressBarClass = 'bg-orange-500';
            break;
        default:
            iconColor = '#ff5500'; // Theme Accent
            progressBarClass = 'bg-accent-orange';
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        background: themeValue('--surface-overlay', 'rgba(21, 26, 33, 0.98)'),
        color: themeValue('--text-primary', '#f8fafc'),
        iconColor: iconColor,
        customClass: {
            popup: 'ui-toast backdrop-blur-xl rounded-2xl p-4',
            timerProgressBar: progressBarClass,
            title: 'text-sm font-semibold'
        },
        showClass: {
            popup: 'animate__animated animate__fadeInRight animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutRight animate__faster'
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: type,
        title: text
    });
}

// Global Styled Confirmation helper
window.confirmAction = function (title = 'Are you sure?', text = '', icon = 'warning', confirmText = 'Yes, proceed', isDanger = false, cancelText = 'Cancel') {
    if (typeof title === 'object' && title !== null) {
        const config = title;
        title = config.title || 'Are you sure?';
        text = config.text || '';
        icon = config.icon || 'warning';
        confirmText = config.confirmButtonText || config.confirmText || 'Yes, proceed';
        cancelText = config.cancelButtonText || config.cancelText || 'Cancel';
        isDanger = config.isDanger || config.danger || config.mode === 'danger' || false;
    }

    const confirmColor = isDanger ? themeValue('--state-error', '#ef4444') : themeValue('--brand-primary', '#f7a600');
    const confirmBtnClass = isDanger
        ? 'px-6 py-2.5 rounded-xl font-semibold bg-red-500 text-white shadow-lg shadow-red-500/20 transition-transform hover:scale-105 active:scale-95'
        : 'ui-button-primary px-6 py-2.5 rounded-xl font-semibold shadow-lg transition-transform hover:scale-105 active:scale-95';

    return Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: confirmColor,
        cancelButtonColor: themeValue('--surface-muted', 'rgba(255,255,255,0.05)'),
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        background: themeValue('--surface-overlay', '#151a21'),
        color: themeValue('--text-primary', '#f8fafc'),
        backdrop: 'rgba(11,14,17,0.66)',
        customClass: {
            popup: 'ui-dialog rounded-3xl p-6 glow-border',
            title: 'text-xl font-heading font-bold mb-2',
            htmlContainer: 'text-sm text-text-secondary mb-6',
            confirmButton: confirmBtnClass,
            cancelButton: 'ui-button-secondary px-6 py-2.5 rounded-xl font-semibold transition-colors'
        },
        buttonsStyling: false
    }).then((result) => {
        return result.isConfirmed;
    });
}



// Global form submission handler
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();

    let form = $(this);
    let submitBtn = form.find('button[type="submit"]');
    let originalBtnText = submitBtn.html();

    // Disable button and show spinner
    let loadingText = submitBtn.data('loading-text') || 'Loading...';
    submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ' + loadingText);

    $.ajax({
        url: form.attr('action'),
        method: form.attr('method'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        complete: function () {
            // Check if form has captcha and reset it
            if (window.grecaptcha && form.find('.g-recaptcha').length > 0) {
                grecaptcha.reset();
            }
        },
        success: function (response) {
            if (response.status === 'success') {
                if (typeof toastNotification === 'function') {
                    toastNotification(response.message, 'success');
                }

                let action = form.data('action');

                if (action === 'redirect' || form.data('redirect') || response.redirect) {
                    // Check if form has data-redirect, otherwise use server response
                    let redirectUrl = form.data('redirect') || response.redirect;
                    if (redirectUrl) {
                        setTimeout(function () {
                            window.location.href = redirectUrl;
                        }, 800);
                    }
                    // Do NOT re-enable button
                } else if (action === 'reload') {
                    setTimeout(function () {
                        location.reload();
                    }, 800);
                    // Do NOT re-enable button
                } else {
                    // unexpected success action or reset
                    if (action === 'reset') {
                        form.trigger('reset');
                    }
                    submitBtn.prop('disabled', false).html(originalBtnText);
                }
            } else {
                submitBtn.prop('disabled', false).html(originalBtnText);
                if (typeof toastNotification === 'function') {
                    toastNotification(response.message, 'error');
                }
            }
        },
        error: function (xhr) {
            submitBtn.prop('disabled', false).html(originalBtnText);
            let message = 'Something went wrong';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                message = xhr.responseJSON.error;
            }

            if (typeof toastNotification === 'function') {
                toastNotification(message, 'error');
            }
        }
    });
});


window.showPendingToast = function () {
    const pending = sessionStorage.getItem('pendingToast');
    if (!pending) {
        return;
    }

    try {
        const payload = JSON.parse(pending);
        if (payload && payload.message && typeof window.toastNotification === 'function') {
            window.toastNotification(payload.message, payload.type || 'success');
        }
    } catch (e) {
        console.error('Failed to parse pending toast payload', e);
    } finally {
        sessionStorage.removeItem('pendingToast');
    }
};

$(function () {
    window.showPendingToast();
});

// Global Copy to Clipboard Handler
$(document).on('click', '.copy-btn', function (e) {
    e.preventDefault();
    let text = $(this).attr('data-clipboard-text');
    if (text) {
        navigator.clipboard.writeText(text).then(() => {
            if (typeof window.toastNotification === 'function') {
                window.toastNotification('Copied to clipboard!', 'success');
            }
        }).catch(err => {
            console.error('Failed to copy: ', err);
            if (typeof window.toastNotification === 'function') {
                window.toastNotification('Failed to copy!', 'error');
            }
        });
    }
});


// Mobile Sidebar Toggle - logic moved to blade template for granular control
