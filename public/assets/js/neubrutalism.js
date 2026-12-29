/**
 * Neubrutalism JS Interactions
 * LPPM AMIK Taruna
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Reveal Elements on Scroll
    const revealOnScroll = () => {
        const elements = document.querySelectorAll('.card:not(.modal-content), .neu-stat-card, .section-header, .table-responsive');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('neu-animate-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        elements.forEach(el => {
            el.style.opacity = '0'; // Hidden initially
            observer.observe(el);
        });
    };

    // 2. Button Micro-interactions
    const initButtonEffects = () => {
        const btns = document.querySelectorAll('.btn');
        btns.forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                btn.style.transition = 'all 0.1s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            });
        });
    };

    // 3. Sidebar Interaction refinement
    const initSidebarFix = () => {
        const sidebarToggle = document.querySelector('[data-toggle="sidebar"]');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                document.body.classList.toggle('sidebar-show');
            });
        }
    };

    // 4. Smooth Scrolling for anchors
    const initSmoothScroll = () => {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    };

    // 5. Generic Confirmation with SweetAlert2
    const initConfirm = () => {
        // Hapus (Delete)
        $(document).on('click', '.btn-delete, .delete-user-btn', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const message = $(this).data('message') || "Data yang dihapus tidak bisa dikembalikan!";
            
            Swal.fire({
                title: 'YAKIN INGIN HAPUS?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#FF4444',
                cancelButtonColor: '#0d0d0d',
                confirmButtonText: 'YA, HAPUS!',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'swal2-neubrutalism'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Setuju / Umum (Generic Confirm)
        $(document).on('click', '.btn-confirm', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const message = $(this).data('message') || "Apakah Anda yakin ingin melanjutkan?";
            const title = $(this).data('title') || "KONFIRMASI";
            const confirmText = $(this).data('confirm-text') || "YA, LANJUTKAN!";
            
            Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#008B8B',
                cancelButtonColor: '#0d0d0d',
                confirmButtonText: confirmText,
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'swal2-neubrutalism'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    };

    // Initialize all
    revealOnScroll();
    initButtonEffects();
    initSidebarFix();
    initSmoothScroll();
    initConfirm();
});

// Helper for animations
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        // Custom property for spotlight effect if needed
        card.style.setProperty('--mouse-x', `${x}px`);
        card.style.setProperty('--mouse-y', `${y}px`);
    });
});
