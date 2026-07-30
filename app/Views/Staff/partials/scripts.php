<script>
    // Profile Dropdown Toggle
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!profileBtn.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Prevent dropdown from closing when clicking inside
        profileDropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

    // Philippine Time Update
    function updatePhilippineTime() {
        const phTimeElement = document.getElementById('ph-time');
        const phDateElement = document.getElementById('ph-date');
        
        if (!phTimeElement || !phDateElement) return;
        
        const now = new Date();
        const phTime = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
        
        const hours = String(phTime.getHours()).padStart(2, '0');
        const minutes = String(phTime.getMinutes()).padStart(2, '0');
        const seconds = String(phTime.getSeconds()).padStart(2, '0');
        
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        const dayName = days[phTime.getDay()];
        const monthName = months[phTime.getMonth()];
        const date = phTime.getDate();
        const year = phTime.getFullYear();
        
        phTimeElement.textContent = `${hours}:${minutes}:${seconds}`;
        phDateElement.textContent = `${dayName}, ${monthName} ${date}, ${year}`;
    }

    updatePhilippineTime();
    setInterval(updatePhilippineTime, 1000);
</script>
