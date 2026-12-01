<style>
    .about-backdrop {
        position: fixed;
        inset: 0;
        z-index: 80;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(8, 20, 36, .34);
    }

    .about-backdrop.is-open {
        display: flex;
    }

    .about-dialog {
        width: min(520px, 100%);
        border-radius: 18px;
        background: #ffffff;
        color: #08213f;
        box-shadow: 0 22px 70px rgba(15, 23, 42, .32);
        padding: 26px 34px 30px;
        font-family: 'Inter', 'Khmer OS Siemreap', Arial, sans-serif;
    }

    .about-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .about-title {
        margin: 0;
        color: #08213f;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: 0;
    }

    .about-close {
        width: 34px;
        height: 34px;
        border: 0;
        background: transparent;
        color: #08213f;
        cursor: pointer;
        font-size: 38px;
        line-height: 28px;
    }

    .about-list {
        margin: 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 12px;
    }

    .about-item {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        align-items: start;
        column-gap: 14px;
        color: #091a36;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.26;
    }

    .about-icon {
        width: 28px;
        height: 28px;
        color: #0f9b20;
        margin-top: 1px;
    }

    .about-developers {
        margin: 24px 0 12px;
        color: #08213f;
        font-size: 24px;
        font-weight: 700;
    }

    .about-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .about-tag {
        display: inline-flex;
        align-items: center;
        min-height: 40px;
        border-radius: 14px;
        background: #0d961d;
        color: #ffffff;
        padding: 8px 18px;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.1;
        white-space: nowrap;
    }

    @media (max-width: 640px) {
        .about-dialog {
            padding: 24px 28px 28px;
        }

        .about-title {
            font-size: 25px;
        }

        .about-item {
            font-size: 22px;
        }

        .about-developers {
            font-size: 22px;
        }

        .about-tag {
            font-size: 18px;
        }
    }
</style>

<div class="about-backdrop screen-only" id="about-system-modal" aria-hidden="true">
    <section class="about-dialog" role="dialog" aria-modal="true" aria-labelledby="about-system-title">
        <div class="about-header">
            <h2 class="about-title" id="about-system-title">About this system</h2>
            <button type="button" class="about-close" data-about-close aria-label="Close">&times;</button>
        </div>

        <ul class="about-list">
            <li class="about-item">
                <svg class="about-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-3.31 0-6 1.57-6 3.5V20h9.25a6.98 6.98 0 0 1-.74-7H9Zm10.7-1.8-4 2.1A3 3 0 0 0 14 16v1.2c0 2.06 1.21 3.94 3.09 4.79l2.61 1.18 2.61-1.18A5.25 5.25 0 0 0 25.4 17.2V16a3 3 0 0 0-1.7-2.7l-4-2.1Z"/>
                </svg>
                <span>Confidential certificate verification</span>
            </li>
            <li class="about-item">
                <svg class="about-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2 4 5.4v6.1c0 5.05 3.41 9.76 8 10.5 4.59-.74 8-5.45 8-10.5V5.4L12 2Zm0 3.2 5 2.13v4.17c0 3.58-2.03 6.92-5 7.86V5.2Z"/>
                </svg>
                <span>Tamper-proof & trustworthy data</span>
            </li>
            <li class="about-item">
                <svg class="about-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17 9V7a5 5 0 0 0-10 0v2H5.8A1.8 1.8 0 0 0 4 10.8v8.4A1.8 1.8 0 0 0 5.8 21h12.4a1.8 1.8 0 0 0 1.8-1.8v-8.4A1.8 1.8 0 0 0 18.2 9H17Zm-8 0V7a3 3 0 0 1 6 0v2H9Z"/>
                </svg>
                <span>Secure & reliable authentication</span>
            </li>
            <li class="about-item">
                <svg class="about-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="m12 1.5 1.75 2.7 3.15-1.03.33 3.2 3.2.33-1.03 3.15 2.7 1.75-2.7 1.75 1.03 3.15-3.2.33-.33 3.2-3.15-1.03L12 21.7l-1.75-2.7-3.15 1.03-.33-3.2-3.2-.33 1.03-3.15-2.7-1.75 2.7-1.75L3.57 6.7l3.2-.33.33-3.2 3.15 1.03L12 1.5Z"/>
                </svg>
                <span>Trusted by National University of Battambang</span>
            </li>
        </ul>

        <p class="about-developers">Developers:</p>
        <div class="about-tags">
            <span class="about-tag">Mr. Eng Titya</span>
            <span class="about-tag">Mr. Sak Mengseu</span>
        </div>
    </section>
</div>

<script>
    (() => {
        const modal = document.getElementById('about-system-modal');
        const openButton = document.querySelector('[data-about-open]');
        const closeButtons = document.querySelectorAll('[data-about-close]');

        if (!modal || !openButton) {
            return;
        }

        const openModal = () => {
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        };

        const closeModal = () => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        };

        openButton.addEventListener('click', openModal);
        closeButtons.forEach((button) => button.addEventListener('click', closeModal));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    })();
</script>
