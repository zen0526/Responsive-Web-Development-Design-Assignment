
document.addEventListener('DOMContentLoaded',function(){
    // Profile Sidebar: Tab Buttons
    const button_personalInfo = document.getElementById('profilePage-sidebar-personalInfo');
    const button_vehicle = document.getElementById('profilePage-sidebar-vehicle');
    const button_reviews = document.getElementById('profilePage-sidebar-reviews');

    const sidebarButtons = [button_personalInfo, button_vehicle, button_reviews];

    // Profile: Contents
    const content_personalInfo = document.getElementById('profilePage-content-personalInfo');
    const content_vehicle = document.getElementById('profilePage-content-vehicle');
    const content_reviews = document.getElementById('profilePage-content-reviews');

    const profileContents = [content_personalInfo, content_vehicle, content_reviews];

    
    // Check if all elements exists
    if (sidebarButtons.some(btn => !btn) || profileContents.some(content => !content)) {
        console.error('Profile sidebar buttons could not initialize because required elements were not found.');
        return;
    }

    // Activate a specific tab based on name
    function activateTab(tabName) {
        sidebarButtons.forEach(btn => btn.classList.remove('active'));
        profileContents.forEach(content => content.classList.add('hidden'));

        switch (tabName) {
            case 'vehicle':
                button_vehicle.classList.add('active');
                content_vehicle.classList.remove('hidden');
                break;
            case 'reviews':
                button_reviews.classList.add('active');
                content_reviews.classList.remove('hidden');
                break;
            case 'personal':
            default:
                button_personalInfo.classList.add('active');
                content_personalInfo.classList.remove('hidden');
                break;
        }
    }

    // All Hidden Except the tab chosen by server when page first loads
    const initialTab = (window.initialProfileTab || 'personal').toLowerCase();
    activateTab(initialTab);

    // Side bar Buttons: when clicked
    sidebarButtons.forEach(button =>{
        button.addEventListener('click', function(){
            // Clicked button -> Activate relevant tab
            if (button === button_personalInfo) {
                activateTab('personal');
                window.initialProfileTab = 'personal';
            } else if (button === button_vehicle) {
                activateTab('vehicle');
                window.initialProfileTab = 'vehicle';
            } else if (button === button_reviews) {
                activateTab('reviews');
                window.initialProfileTab = 'reviews';
            }
        });
    });

    // Personal Info + Car: Cancel Button behavior
    const cancelButton_personalInfo = document.getElementById('cancelBtn-personalInfo');
    const cancelButton_vehicle = document.getElementById('cancelBtn-vehicle');
    const personalInfoForm = document.getElementById('profileForm-personalInfo');
    const vehicleForm = document.getElementById('profileForm-car');

    function profileFormsRefresh(formToReset, targetTab) {
        if (formToReset) {
            formToReset.reset();
        }
        activateTab(targetTab);
        window.initialProfileTab = targetTab;
    }

    if (cancelButton_personalInfo && personalInfoForm) {
        cancelButton_personalInfo.addEventListener('click', function(){
            profileFormsRefresh(personalInfoForm, 'personal');
        }); 
    }

    if (cancelButton_vehicle && vehicleForm) {
        cancelButton_vehicle.addEventListener('click', function(){
            profileFormsRefresh(vehicleForm, 'vehicle');
        }); 
    }

});








