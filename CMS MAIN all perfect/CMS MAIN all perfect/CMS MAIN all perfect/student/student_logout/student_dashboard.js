function handleCancel() {
    const promptSection = document.getElementById('prompt-section');
    promptSection.classList.add('fade-out');

    let emojiCount = 0;
    const emojiInterval = setInterval(() => {
        if (emojiCount >= 30) {
            clearInterval(emojiInterval);
            return;
        }
        createFloatingEmoji();
        emojiCount++;
    }, 100);

    setTimeout(() => {
        promptSection.style.display = 'none';

        const cancelSection = document.createElement('div');
        cancelSection.style.opacity = '0';
        cancelSection.style.transform = 'scale(0.95)';
        cancelSection.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        cancelSection.style.textAlign = 'center';

        cancelSection.innerHTML = '<h2>I KNOW YOU WONT!!!</h2>';

        document.querySelector('.clay-card').appendChild(cancelSection);

        setTimeout(() => {
            cancelSection.style.opacity = '1';
            cancelSection.style.transform = 'scale(1)';
        }, 50);

        setTimeout(() => {
            clearInterval(emojiInterval);

            // ✅ Always go to dashboard
            redirect_to_student_dashboard();

        }, 2500);
    }, 400);
}