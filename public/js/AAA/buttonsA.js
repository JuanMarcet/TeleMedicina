    const root = document.documentElement;
    const smallBtn = document.getElementById('font-small');
    const normalBtn = document.getElementById('font-normal');
    const largeBtn = document.getElementById('font-large');

    // Aplica el tamaño guardado si existe
    const savedFontSize = localStorage.getItem('preferredFontSize');
    if (savedFontSize) {
        root.style.fontSize = savedFontSize;
    }

    smallBtn.addEventListener('click', () => {
        root.style.fontSize = '14px';
        localStorage.setItem('preferredFontSize', '14px');
    });

    normalBtn.addEventListener('click', () => {
        root.style.fontSize = '16px';
        localStorage.setItem('preferredFontSize', '16px');
    });

    largeBtn.addEventListener('click', () => {
        root.style.fontSize = '18px';
        localStorage.setItem('preferredFontSize', '18px');
    });
