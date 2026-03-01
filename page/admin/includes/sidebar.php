<style>
    /* Responsive Sidebar Styles */
    .nk-aside {
        margin-top: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        position: fixed !important;
        top: 80px !important;
        left: 0 !important;
        height: calc(100vh - 80px) !important;
        overflow: hidden !important;
        z-index: 900 !important;
        width: 280px !important;
        display: flex !important;
        flex-direction: column !important;
        transition: all 0.3s ease-in-out !important;
        transform: translateX(-100%) !important;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1) !important;
        background-color: #0a1628 !important; /* Updated to #0a1628 */
    }
    
    /* Show sidebar when has-aside class is present */
    body.has-aside .nk-aside {
        transform: translateX(0) !important;
    }
    
    /* Tablet styles */
    @media (min-width: 768px) {
        .nk-aside {
            width: 240px !important;
            transform: translateX(0) !important;
        }
        
        body.has-aside .nk-content {
            margin-left: 240px !important;
            padding-left: 15px !important;
        }
    }
    
    /* Desktop styles */
    @media (min-width: 992px) {
        .nk-aside {
            width: 280px !important;
        }
        
        body.has-aside .nk-content {
            margin-left: 280px !important;
            padding-left: 20px !important;
        }
    }
    
    /* Mobile menu toggle button */
    .mobile-menu-toggle {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: #0a1628; /* Updated to match sidebar */
        color: white;
        border: none;
        border-radius: 4px;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 14px;
        box-shadow: 0 2px 8px rgba(10, 22, 40, 0.3);
    }
    
    @media (max-width: 767px) {
        .mobile-menu-toggle {
            display: block;
        }
        
        body.has-aside .nk-content {
            margin-left: 0 !important;
            padding-left: 15px !important;
        }
        
        body.has-aside::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 899;
        }
    }
    
    /* Scrollable sidebar content */
    .nk-sidebar-menu-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    .nk-sidebar-menu {
        padding: 15px 0 !important;
        margin: 0 !important;
        overflow-y: auto !important;
        flex: 1;
        height: 100%;
        max-height: calc(100vh - 80px - 50px) !important; /* Account for header and close button */
    }
    
    /* Custom scrollbar styling for sidebar menu */
    .nk-sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }
    
    .nk-sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
    }
    
    .nk-sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 3px;
    }
    
    .nk-sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.25);
    }
    
    /* Hide scrollbar when not hovering */
    .nk-sidebar-menu {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.15) rgba(255, 255, 255, 0.05);
    }
    
    .nk-sidebar-menu:hover {
        scrollbar-color: rgba(255, 255, 255, 0.25) rgba(255, 255, 255, 0.1);
    }
    
    .nk-aside .nk-menu {
        padding: 0 !important;
        margin: 0 !important;
        min-height: min-content;
    }
    
    .nk-aside .nk-menu-item {
        margin: 0 !important;
    }
    
    /* Smaller font sizes for menu items */
    .nk-aside .nk-menu-link {
        padding: 10px 15px !important;
        font-size: 13px !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: all 0.2s ease;
    }
    
    @media (min-width: 768px) {
        .nk-aside .nk-menu-link {
            padding: 12px 20px !important;
            font-size: 14px !important;
        }
    }
    
    .nk-aside .nk-menu-sub .nk-menu-link {
        padding: 8px 15px 8px 45px !important;
        font-size: 12.5px !important;
    }
    
    @media (min-width: 768px) {
        .nk-aside .nk-menu-sub .nk-menu-link {
            padding: 10px 20px 10px 50px !important;
            font-size: 13px !important;
        }
    }
    
    .nk-aside .nk-menu-link,
    .nk-aside .nk-menu-text,
    .nk-aside .nk-menu-icon,
    .nk-aside .nk-menu-icon em,
    .nk-aside .overline-title,
    .nk-aside .nk-menu-badge {
        color: white !important;
    }
    
    .nk-aside .nk-menu-link:hover,
    .nk-aside .nk-menu-link:focus {
        color: white !important;
        background-color: rgba(162, 0, 37, 0.15) !important; /* Subtle red hover on dark blue */
    }
    
    .nk-aside .nk-menu-link {
        display: flex !important;
        align-items: center !important;
    }
    
    /* Smaller heading font sizes */
    .nk-aside .nk-menu-heading {
        padding: 15px 15px 8px 15px !important;
        margin: 0 !important;
        position: sticky;
        top: 0;
        background-color: #0a1628; /* Updated to match sidebar */
        z-index: 1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    
    .nk-aside .nk-menu-heading .overline-title {
        font-size: 11px !important;
        letter-spacing: 1px !important;
        opacity: 0.7 !important;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.7) !important;
    }
    
    @media (min-width: 768px) {
        .nk-aside .nk-menu-heading {
            padding: 20px 20px 10px 20px !important;
        }
        
        .nk-aside .nk-menu-heading .overline-title {
            font-size: 12px !important;
        }
    }
    
    /* Fixed close button at bottom */
    .nk-aside-close {
        background-color: #0a1628 !important; /* Updated to match sidebar */
        padding: 15px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        position: sticky;
        bottom: 0;
        z-index: 2;
        flex-shrink: 0;
    }
    
    .nk-aside-close a {
        color: white !important;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    
    .nk-aside-close a:hover {
        color: #a20025 !important; /* Red on hover for close button */
    }
    
    /* Hide close button on desktop */
    @media (min-width: 768px) {
        .nk-aside-close {
            display: none !important;
        }
        
        .nk-sidebar-menu {
            max-height: calc(100vh - 80px) !important;
        }
    }
    
    /* Push main content to the right */
    body.has-aside .nk-content {
        margin-left: 280px !important;
        padding-left: 20px !important;
        transition: margin-left 0.3s ease-in-out !important;
    }
    
    body.has-aside .nk-content-inner {
        margin-left: 0 !important;
    }
    
    body.has-aside .nk-content-body {
        margin-left: 0 !important;
    }
    
    /* Adjust container */
    body.has-aside .container,
    body.has-aside .container-fluid,
    body.has-aside .container-lg,
    body.has-aside .container-xl,
    body.has-aside .wide-xl {
        margin-left: 0 !important;
        padding-left: 20px !important;
    }
    
    /* Menu icons sizing */
    .nk-aside .nk-menu-icon {
        font-size: 16px !important;
        width: 20px !important;
        margin-right: 12px !important;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }
    
    .nk-aside .nk-menu-link:hover .nk-menu-icon {
        color: #a20025 !important; /* Red icon on hover */
    }
    
    @media (min-width: 768px) {
        .nk-aside .nk-menu-icon {
            font-size: 18px !important;
            width: 24px !important;
            margin-right: 15px !important;
        }
    }
    
    /* Active state for menu items */
    .nk-aside .nk-menu-item.active > .nk-menu-link {
        background-color: rgba(162, 0, 37, 0.25) !important;
        border-left: 3px solid #a20025 !important;
        position: relative;
    }
    
    .nk-aside .nk-menu-item.active > .nk-menu-link::after {
        content: '';
        position: absolute;
        right: -3px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        background-color: #a20025;
        border-radius: 50%;
        box-shadow: 0 0 0 3px rgba(162, 0, 37, 0.2);
    }
    
    /* Smooth scrolling */
    .nk-sidebar-menu {
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Submenu styles */
    .nk-menu-sub {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-in-out;
        background-color: rgba(0, 0, 0, 0.1);
    }
    
    .nk-menu-item.has-sub.open > .nk-menu-sub {
        max-height: 500px;
    }
    
    /* Submenu link hover effect */
    .nk-menu-sub .nk-menu-link:hover {
        background-color: rgba(162, 0, 37, 0.1) !important;
        padding-left: 55px !important;
    }
    
    /* Submenu indicator */
    .nk-menu-toggle::after {
        content: '\f107';
        font-family: 'Nioicon';
        margin-left: auto;
        transition: transform 0.3s ease;
        color: rgba(255, 255, 255, 0.5);
    }
    
    .nk-menu-item.has-sub.open > .nk-menu-link .nk-menu-toggle::after {
        transform: rotate(180deg);
        color: #a20025;
    }
    
    /* Ensure proper spacing for last item */
    .nk-menu-item:last-child {
        margin-bottom: 20px !important;
    }
    
    /* Dashboard link special styling */
    .nk-menu-item:first-child .nk-menu-link {
        background-color: rgba(162, 0, 37, 0.1);
        border-left: 3px solid transparent;
    }
    
    .nk-menu-item:first-child .nk-menu-link:hover {
        background-color: rgba(162, 0, 37, 0.2) !important;
    }
    
    /* Logout button special styling */
    #logoutBtn {
        color: rgba(255, 255, 255, 0.8) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 10px;
    }
    
    #logoutBtn:hover {
        color: #a20025 !important;
        background-color: rgba(162, 0, 37, 0.1) !important;
    }
    
    /* Animation for sidebar appearance */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .nk-menu-item {
        animation: slideIn 0.3s ease forwards;
        opacity: 0;
    }
    
    .nk-menu-item:nth-child(1) { animation-delay: 0.05s; }
    .nk-menu-item:nth-child(2) { animation-delay: 0.1s; }
    .nk-menu-item:nth-child(3) { animation-delay: 0.15s; }
    .nk-menu-item:nth-child(4) { animation-delay: 0.2s; }
    .nk-menu-item:nth-child(5) { animation-delay: 0.25s; }
    .nk-menu-item:nth-child(6) { animation-delay: 0.3s; }
    .nk-menu-item:nth-child(7) { animation-delay: 0.35s; }
    .nk-menu-item:nth-child(8) { animation-delay: 0.4s; }
    .nk-menu-item:nth-child(9) { animation-delay: 0.45s; }
    .nk-menu-item:nth-child(10) { animation-delay: 0.5s; }
    .nk-menu-item:nth-child(11) { animation-delay: 0.55s; }
    .nk-menu-item:nth-child(12) { animation-delay: 0.6s; }
    .nk-menu-item:nth-child(13) { animation-delay: 0.65s; }
    
    /* Responsive tweaks for smaller screens */
    @media (max-width: 576px) {
        .nk-aside {
            width: 260px !important;
        }
        
        .nk-aside .nk-menu-link {
            padding: 10px 12px !important;
            font-size: 12.5px !important;
        }
        
        .nk-aside .nk-menu-sub .nk-menu-link {
            padding: 8px 12px 8px 40px !important;
        }
        
        .nk-aside .nk-menu-icon {
            font-size: 15px !important;
            margin-right: 10px !important;
        }
    }
</style>

<!-- Mobile Menu Toggle Button -->
<button class="mobile-menu-toggle" id="mobileMenuToggle">
    <em class="icon ni ni-menu"></em> Menu
</button>

<div class="nk-aside" data-content="sideNav" data-toggle-overlay="true" data-toggle-screen="lg" data-toggle-body="true">
    <div class="nk-sidebar-menu-wrapper">
        <div class="nk-sidebar-menu" data-simplebar>
            <ul class="nk-menu">
                <li class="nk-menu-heading">
                    <h6 class="overline-title text-primary-alt">Dashboards</h6>
                </li>
                <li class="nk-menu-item"><a href="https://rijhub.com/aa/admin/" class="nk-menu-link"><span class="nk-menu-icon"><em
                                class="icon ni ni-growth"></em></span><span class="nk-menu-text">Dashboard</span></a>
                </li>
                <li class="nk-menu-heading">
                    <h6 class="overline-title text-primary-alt">Main Pages</h6>
                </li>
                <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                            class="nk-menu-icon"><em class="icon ni ni-users"></em></span><span
                            class="nk-menu-text">User Management</span></a>
                    <ul class="nk-menu-sub">
                        <li class="nk-menu-item"><a href="/aa/usersmgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Users</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/artisansmgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Artisans</span></a></li>
                    </ul>
                </li>
                
                <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                            class="nk-menu-icon"><em class="icon ni ni-tranx"></em></span><span 
                            class="nk-menu-text">Transactions</span></a>
                    <ul class="nk-menu-sub">
                        <li class="nk-menu-item"><a href="/aa/transactionmgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Manage Transaction</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/companymgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Company Transactions</span></a></li>
                    </ul>
                </li>
                <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                            class="nk-menu-icon"><em class="icon ni ni-briefcase"></em></span><span class="nk-menu-text">Services</span></a>
                    <ul class="nk-menu-sub">
                        <li class="nk-menu-item"><a href="/aa/jobcategorymgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Service Categories</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/jobmgmt/" class="nk-menu-link"><span
                                    class="nk-menu-text">Jobs</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/walletmanagement/" class="nk-menu-link"><span
                                    class="nk-menu-text">Wallet Services</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/adsmanager/" class="nk-menu-link"><span
                                    class="nk-menu-text">Ads Manager</span></a></li>
                    </ul>
                </li>
                <li class="nk-menu-item has-sub"><a href="#" class="nk-menu-link nk-menu-toggle"><span
                            class="nk-menu-icon"><em class="icon ni ni-calendar-booking"></em></span><span class="nk-menu-text">Bookings Management</span></a>
                    <ul class="nk-menu-sub">
                        <li class="nk-menu-item"><a href="/aa/bookings-overview/" class="nk-menu-link"><span
                                    class="nk-menu-text">All Bookings Overview</span></a></li>
                        <li class="nk-menu-item"><a href="/aa/quotes-overview/" class="nk-menu-link"><span
                                    class="nk-menu-text">All Quotes Overview</span></a></li>
                    </ul>
                </li>
                
                <li class="nk-menu-heading">
                    <h6 class="overline-title text-primary-alt">Auth</h6>
                </li>
                <li class="nk-menu-item"><a href="/aa/adminmanagement/" class="nk-menu-link"><span class="nk-menu-icon"><em
                                class="icon ni ni-text-rich"></em></span><span class="nk-menu-text">Admin Management</span></a></li>
                <li class="nk-menu-item"><a href="/aa/support/" class="nk-menu-link"><span class="nk-menu-icon"><em
                                class="icon ni ni-text-rich"></em></span><span class="nk-menu-text">Support</span></a></li>
                <li class="nk-menu-item"><a href="#" id="logoutBtn" class="nk-menu-link"
                onclick="if(confirm('Are you sure you want to logout?')){localStorage.clear();document.cookie='token=; Path=/; Expires=Thu, 01 Jan 1970 00:00:00 GMT';window.location.href='/aa/login/';}return false;"><span class="nk-menu-icon"><em
                                class="icon ni ni-layers"></em></span><span class="nk-menu-text">Log Out</span></a>
                </li>
            </ul>
        </div>
    </div>
    <div class="nk-aside-close"><a href="#" class="toggle" data-target="sideNav"><em class="icon ni ni-cross"></em> Close Menu</a>
    </div>
</div>

<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const body = document.body;
        const menuToggles = document.querySelectorAll('.nk-menu-toggle');
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                body.classList.toggle('has-aside');
                
                // Add/remove backdrop for mobile
                if (window.innerWidth < 768) {
                    if (body.classList.contains('has-aside')) {
                        // Prevent body scrolling when menu is open
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                }
            });
        }
        
        // Toggle submenus
        menuToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.closest('.nk-menu-item.has-sub');
                if (parent) {
                    parent.classList.toggle('open');
                    
                    // Close other open submenus on mobile
                    if (window.innerWidth < 768) {
                        document.querySelectorAll('.nk-menu-item.has-sub.open').forEach(item => {
                            if (item !== parent) {
                                item.classList.remove('open');
                            }
                        });
                    }
                }
            });
        });
        
        // Close menu when clicking on menu item on mobile
        const menuLinks = document.querySelectorAll('.nk-menu-link:not(.nk-menu-toggle)');
        menuLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (window.innerWidth < 768) {
                    body.classList.remove('has-aside');
                    document.body.style.overflow = '';
                }
            });
        });
        
        // Close menu when clicking on close button
        const closeBtn = document.querySelector('.nk-aside-close a');
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                body.classList.remove('has-aside');
                if (window.innerWidth < 768) {
                    document.body.style.overflow = '';
                }
            });
        }
        
        // Close menu when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 768 && 
                body.classList.contains('has-aside') &&
                !e.target.closest('.nk-aside') && 
                !e.target.closest('#mobileMenuToggle')) {
                body.classList.remove('has-aside');
                document.body.style.overflow = '';
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                // Ensure sidebar is visible on tablet/desktop
                body.classList.add('has-aside');
                document.body.style.overflow = '';
            } else {
                // Hide sidebar on mobile by default
                body.classList.remove('has-aside');
                // Close all submenus on mobile resize
                document.querySelectorAll('.nk-menu-item.has-sub.open').forEach(item => {
                    item.classList.remove('open');
                });
            }
        });
        
        // Initialize based on screen size
        if (window.innerWidth >= 768) {
            body.classList.add('has-aside');
        }
        
        // Add active class to current page menu item
        const currentPath = window.location.pathname;
        const menuLinksAll = document.querySelectorAll('.nk-menu-link[href]');
        
        menuLinksAll.forEach(link => {
            const href = link.getAttribute('href');
            if (href && href !== '#' && currentPath.includes(href.replace(/\/$/, ''))) {
                const menuItem = link.closest('.nk-menu-item');
                if (menuItem) {
                    menuItem.classList.add('active');
                }
                
                // Open parent submenu if exists
                const parentSub = link.closest('.nk-menu-sub');
                if (parentSub) {
                    const parentItem = parentSub.closest('.nk-menu-item.has-sub');
                    if (parentItem) {
                        parentItem.classList.add('open');
                    }
                }
            }
        });
        
        // Initialize SimpleBar if available
        if (typeof SimpleBar !== 'undefined') {
            new SimpleBar(document.querySelector('.nk-sidebar-menu'), {
                autoHide: true,
                scrollbarMinSize: 30,
            });
        }
        
        // Add hover effects for menu items
        document.querySelectorAll('.nk-menu-link').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>