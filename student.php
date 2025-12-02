<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Management Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/react@18/umd/react.development.js" crossorigin></script>
  <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js" crossorigin></script>
  <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
  
  <style>
    /* Using Inter font from Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
   
    /* 1. Ensure HTML and BODY start at the very top */
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    /* --- FIX APPLIED HERE --- */
    /* Removed display: flex and align-items: center to stop vertical centering, 
       allowing content to flow from the top and be fully scrollable. */
    body {
        min-height: 100vh;
        display: block; /* Changed from flex to block for normal flow */
        padding: 0; /* Removed padding: 20px; */
        color: #fff;
        margin: 0;
        overflow-x: hidden;
        background-color: #000; /* Fallback color for contrast */
    }

    /* ---------------------------------------------------- */
    /* NEW: Combined Drift and Zoom Animation using background-position and background-size */
    /* ---------------------------------------------------- */
    
    @keyframes drift-zoom {
        0% {
            background-size: 100% 100%; /* Starting Zoom */
            background-position: 0% 50%; /* Starting Drift Position (Left side) */
        }
        100% {
            background-size: 135% 135%; /* Ending Zoom (more aggressive) */
            background-position: 100% 50%; /* Ending Drift Position (Right side) */
        }
    }

    /* Webkit prefix for compatibility */
    @-webkit-keyframes drift-zoom {
        0% {
            background-size: 100% 100%;
            background-position: 0% 50%;
        }
        100% {
            background-size: 135% 135%;
            background-position: 100% 50%;
        }
    }

    /* 2. CRITICAL CSS: The fixed background layer */
    .fixed-background {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -1; 
        
        /* Apply the combined animation */
        /* Duration: 8s (Slow and subtle)
           Direction: infinite alternate (Drifts to 100%, then back to 0%)
        */
        animation: drift-zoom 8s linear infinite alternate; 
        -webkit-animation: drift-zoom 8s linear infinite alternate;
        
        /* Image Source and Sizing */
        background-image: 
            linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1)), /* Darker overlay for better contrast */
            url('darma.jpg'); /* Ensure this image path is correct */
        
        background-size: 110% 110%; /* Initial state for smooth start/end */
        background-position: 0% 50%; 
        background-repeat: no-repeat;
        
        /* Performance hint for better rendering */
        will-change: background-size, background-position;
    }


/* ---------------------------------------------------- */
/* End of Theme Implementation                          */
/* ---------------------------------------------------- */

.glass-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      transition: all 0.3s ease;
    }
    .glass-card:hover {
      box-shadow: 0 8px 10px rgba(0, 0, 0, 0.2);
      transform: translateY(-2px);
    }
    .glass-button {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(5px);
      transition: background 0.3s ease;
    }
    .glass-button:hover {
      background: rgba(255, 255, 255, 0.25);
    }
  </style>
</head>
<body>
    <div class="fixed-background"></div>
  <div id="root"></div>

  <script type="text/babel">
    
    // Using React hooks from the global React object
    const { useState } = React;

    // --- SVG Icon Components ---
    
    const IconLayoutDashboard = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <rect width="7" height="9" x="3" y="3" rx="1" /><rect width="7" height="5" x="14" y="3" rx="1" /><rect width="7" height="9" x="14" y="12" rx="1" /><rect width="7" height="5" x="3" y="16" rx="1" />
      </svg>
    );

    const IconBedDouble = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M2 5v10" /><path d="M2 17v2" /><path d="M22 5v10" /><path d="M22 17v2" /><path d="M4 12h16" /><path d="M6 10h2" /><path d="M16 10h2" /><path d="M4 5h16" /><path d="M4 17h16" /><path d="M6 15h2" /><path d="M16 15h2" />
      </svg>
    );

    const IconWrench = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.4 1.4a1 1 0 0 0 1.4 0lA1 1 0 0 0 19 8l-2.2 2.2a2 2 0 0 1-2.8 0L8 4.2a2 2 0 0 1 0-2.8L10.2 2a1 1 0 0 0 1.4 0l1.4 1.4a1 1 0 0 0 1.4 0l.1-.1Z" /><path d="m18.5 8.5 3 3L12 21a2 2 0 0 1-2.8 0L4.2 16a2 2 0 0 1 0-2.8Z" />
      </svg>
    );

    const IconReceiptText = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" /><path d="M14 8H8" /><path d="M16 12H8" /><path d="M12 16H8" />
      </svg>
    );

    const IconUser = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" />
      </svg>
    );

    const IconSearch = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
      </svg>
    );

    const IconChevronLeft = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="m15 18-6-6 6-6" />
      </svg>
    );

    const IconMapPin = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" />
      </svg>
    );

    const IconDollarSign = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <line x1="12" x2="12" y1="2" y2="22" /><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
      </svg>
    );

    const IconCalendar = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" /><line x1="16" x2="16" y1="2" y2="6" /><line x1="8" x2="8" y1="2" y2="6" /><line x1="3" x2="21" y1="10" y2="10" />
      </svg>
    );

    const IconCheck = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M20 6 9 17l-5-5" />
      </svg>
    );

    const IconLogout = ({ className }) => (
      <svg className={className} xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><polyline points="16 17 21 12 16 7" /><line x1="21" y1="12" x2="9" y2="12" />
      </svg>
    );


    // --- Mock Data (omitted for brevity) ---
    const MOCK_USER = {
      name: "Nazmul Hasan Jihan",
      avatar: "https://placehold.co/100x100/E2E8F0/4A5568?text=AJ"
    };
    
    const MOCK_CURRENT_HOSTEL = {
      id: "h-001",
      name: "Bashundhara Hostels",
      room: "A-203",
      rentDueDate: "Nov 10, 2025",
      rentStatus: "Paid"
    };

    const MOCK_AREAS = [
      { id: "a-01", name: "Downtown" },
      { id: "a-02", name: "University Square" },
      { id: "a-03", name: "North Campus" },
      { id: "a-04", name: "Southside" },
    ];

    const MOCK_HOSTELS = [
      { id: "h-001", name: "Bashundhara Hostel", area: "Bashundhara", price: 450, rating: 4.8, available: true, image: "12.jpg", description: "A top-tier hostel offering premium services, high-speed Wi-Fi, and a rooftop terrace. Perfect for professionals and students seeking comfort.", amenities: ["High-speed Wi-Fi", "Rooftop Terrace", "24/7 Security", "Air Conditioning", "Common Kitchen"] },
      { id: "h-002", name: "Hostel By Zoofamily", area: "Bashundhara", price: 300, rating: 4.2, available: true, image: "13.jpg", description: "The perfect spot for travelers on a budget. We offer clean dorms, a friendly atmosphere, and are located right in the heart of the city.", amenities: ["Free Wi-Fi", "Locker Storage", "Shared Lounge", "Communal Kitchen", "Laundry Facilities"] },
      { id: "h-003", name: "Mir Hostel", area: "mirpur", price: 380, rating: 4.5, available: false, image: "11.jpg", description: "Located just steps from the university, this dorm is ideal for students. Features quiet study areas and weekly social events.", amenities: ["Study Lounge", "Free Wi-Fi", "Cafe on-site", "Gym Access", "24/7 Security"] },
      { id: "h-004", name: "Japanese Lodge Hydrangea", area: "Purbachal", price: 410, rating: 4.6, available: true, image: "10.jpg", description: "Modern, clean, and convenient. Campus Side Living provides all the comforts of home, right next to campus.", amenities: ["Private Rooms", "High-speed Wi-Fi", "Air Conditioning", "On-site Parking", "Common Kitchen"] },
      { id: "h-005", name: "Hotel Nyzote Inn", area: "Mohammadpur", price: 390, rating: 4.3, available: true, image: "1.jpg", description: "Explore the vibrant Southside! Our residences offer a blend of comfort and local culture, with easy access to shops and restaurants.", amenities: ["Free-Moving-Wi-Fi", "Ensuite Bathrooms", "Shared Lounge", "24/7 Reception", "Laundry Facilities"] },
       { id: "h-006", name: "matikata hostel", area: "Bashundhara", price: 450, rating: 4.8, available: true, image: "2.jpg", description: "A top-tier hostel offering premium services, high-speed Wi-Fi, and a rooftop terrace. Perfect for professionals and students seeking comfort.", amenities: ["High-speed Wi-Fi", "Rooftop Terrace", "24/7 Security", "Air Conditioning", "Common Kitchen"] },
      { id: "h-007", name: "Diabari Hostel", area: "Uttara", price: 300, rating: 4.2, available: true, image: "3.jpg", description: "The perfect spot for travelers on a budget. We offer clean dorms, a friendly atmosphere, and are located right in the heart of the city.", amenities: ["Free Wi-Fi", "Locker Storage", "Shared Lounge", "Communal Kitchen", "Laundry Facilities"] },
      { id: "h-008", name: "Tulip Homestay", area: "mirpur", price: 380, rating: 4.5, available: false, image: "4.jpg", description: "Located just steps from the university, this dorm is ideal for students. Features quiet study areas and weekly social events.", amenities: ["Study Lounge", "Free-Type", "Cafe on-site", "Gym Access", "24/7 Security"] },
      { id: "h-009", name: "Baridhara Hostel", area: "Baridhara", price: 410, rating: 4.6, available: true, image: "5.jpg", description: "Modern, clean, and convenient. Campus Side Living provides all the comforts of home, right next to campus.", amenities: ["Private Rooms", "High-speed Wi-Fi", "Air Conditioning", "On-site Parking", "Common Kitchen"] },
      { id: "h-010", name: "Nila Hostel", area: "Purbachal", price: 390, rating: 4.3, available: true, image: "6.jpg", description: "Explore the vibrant Southside! Our residences offer a blend of comfort and local culture, with easy access to shops and restaurants.", amenities: ["Free-Moving-Wi-Fi", "Ensuite Bathrooms", "Shared Lounge", "24/7 Reception", "Laundry Facilities"] },
      { id: "h-011", name: "Dhaka Hostel", area: "Bashundhara", price: 450, rating: 4.8, available: true, image: "12.jpg", description: "A top-tier hostel offering premium services, high-speed Wi-Fi, and a rooftop terrace. Perfect for professionals and students seeking comfort.", amenities: ["High-speed Wi-Fi", "Rooftop Terrace", "24/7 Security", "Air Conditioning", "Common Kitchen"] },
      { id: "h-012", name: " jihan By Zoofamily", area: "Bashundhara", price: 300, rating: 4.2, available: true, image: "13.jpg", description: "The perfect spot for travelers on a budget. We offer clean dorms, a friendly atmosphere, and are located right in the heart of the city.", amenities: ["Free Wi-Fi", "Locker Storage", "Shared Lounge", "Communal Kitchen", "Laundry Facilities"] },
      { id: "h-013", name: "raj Hostel", area: "mirpur", price: 380, rating: 4.5, available: false, image: "11.jpg", description: "Located just steps from the university, this dorm is ideal for students. Features quiet study areas and weekly social events.", amenities: ["Study Lounge", "Free Wi-Fi", "Cafe on-site", "Gym Access", "24/7 Security"] },
      { id: "h-014", name: "chinees Lodge Hydrangea", area: "Purbachal", price: 410, rating: 4.6, available: true, image: "10.jpg", description: "Modern, clean, and convenient. Campus Side Living provides all the comforts of home, right next to campus.", amenities: ["Private Rooms", "High-speed Wi-Fi", "Air Conditioning", "On-site Parking", "Common Kitchen"] },
      { id: "h-015", name: "Hotel Nyzote", area: "Mohammadpur", price: 390, rating: 4.3, available: true, image: "1.jpg", description: "Explore the vibrant Southside! Our residences offer a blend of comfort and local culture, with easy access to shops and restaurants.", amenities: ["Free-Moving-Wi-Fi", "Ensuite Bathrooms", "Shared Lounge", "24/7 Reception", "Laundry Facilities"] },
       { id: "h-016", name: "mati hostel", area: "Bashundhara", price: 450, rating: 4.8, available: true, image: "2.jpg", description: "A top-tier hostel offering premium services, high-speed Wi-Fi, and a rooftop terrace. Perfect for professionals and students seeking comfort.", amenities: ["High-speed Wi-Fi", "Rooftop Terrace", "24/7 Security", "Air Conditioning", "Common Kitchen"] },
      { id: "h-017", name: "Uttara Hostel", area: "Uttara", price: 300, rating: 4.2, available: true, image: "3.jpg", description: "The perfect spot for travelers on a budget. We offer clean dorms, a friendly atmosphere, and are located right in the heart of the city.", amenities: ["Free Wi-Fi", "Locker Storage", "Shared Lounge", "Communal Kitchen", "Laundry Facilities"] },
     
    ];

    const MOCK_COMPLAINTS = [
      { id: "c-01", title: "Leaky Faucet in Room A-203", status: "In Progress", date: "Nov 02, 2025" },
      { id: "c-02", title: "Wi-Fi not working on 3rd floor", status: "Pending", date: "Nov 04, 2025" },
      { id: "c-03", title: "Broken light in common room", status: "Completed", date: "Oct 28, 2025" },
    ];
    
    const MOCK_RENT_HISTORY = [
      { id: "r-01", month: "November 2025", amount: 450, status: "Paid", date: "Nov 01, 2025" },
      { id: "r-02", month: "October 2025", amount: 450, status: "Paid", date: "Oct 01, 2025" },
      { id: "r-03", month: "September 2025", amount: 450, status: "Paid", date: "Sep 01, 2025" },
      { id: "r-04", month: "August 2025", amount: 450, status: "Paid", date: "Aug 01, 2025" },
    ];


    // --- Reusable Components ---
    
    // New Top Navigation Bar component
    const TopNavbar = ({ currentPage, setCurrentPage }) => {
      const navItems = [
        { id: 'dashboard', label: 'Dashboard' },
        { id: 'hostelList', label: 'Hostels' },
        { id: 'complaints', label: 'Complaints' },
        { id: 'rent', label: 'Rent' },
        // ** CHANGE 2: Removed 'nid' item **
        { id: 'security', label: 'Security' },
      ];

      return (
        // Changed to bg-amber-900/95 for a darker, less transparent brown navigation menu
        <nav className="w-full bg-coffeeBase/95 backdrop-blur-lg border-b border-white/20 text-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
          
          {/* Logo / Title */}
          <div className="font-bold text-2xl">
            HostelMgmt
          </div>

          {/* Links */}
          <div className="flex items-center space-x-6">
            <ul className="hidden md:flex items-center space-x-6">
              {navItems.map(item => (
                <li key={item.id}>
                  <button
                    onClick={() => setCurrentPage(item.id)}
                    className={`font-medium text-lg text-gray-200 hover:text-white transition-all
                      ${currentPage === item.id 
                        ? 'pb-1 border-b-2 border-white' 
                        : ''
                      }`}
                  >
                    {item.label}
                  </button>
                </li>
              ))}
            </ul>
            
            {/* User/Logout Button */}
            <div className="flex items-center ml-6 border-l border-gray-500 pl-6 space-x-4">
              <span className="font-medium hidden sm:block">Hi, {MOCK_USER.name.split(' ')[0]}</span>
              <button 
                onClick={() => { window.location.href = 'login.php'; }}
                title="Logout"
                className="font-medium text-red-400 hover:text-red-300"
              >
                <IconLogout className="w-6 h-6" />
              </button>
            </div>
          </div>
        </nav>
      );
    };

    // StatCard component restyled for darker brown frosted glass
    const StatCard = ({ title, value, icon, color }) => (
      // Changed to bg-amber-900/95 for a darker, less transparent brown box
      <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div className={`p-3 rounded-full ${color}`}>
          {icon}
        </div>
        <div>
          <div className="text-sm font-medium text-gray-200">{title}</div>
          <div className="text-2xl font-bold text-white">{value}</div>
        </div>
      </div>
    );


    // --- Page Components ---

    // DashboardView restyled for darker brown frosted glass
    const DashboardView = ({ setCurrentPage }) => {
      const rentStatusColor = MOCK_CURRENT_HOSTEL.rentStatus === 'Paid'
        ? 'bg-green-200 text-green-800'
        : 'bg-red-200 text-red-800'; 

      const chartData = [
        { month: 'Jul', expenses: 60 },
        { month: 'Aug', expenses: 50 },
        { month: 'Sep', expenses: 70 },
        { month: 'Oct', expenses: 90 },
        { month: 'Nov', expenses: 80 },
      ];

      return (
        <div className="space-y-8">
          <h1 className="text-3xl font-bold text-white">Welcome back, {MOCK_USER.name.split(' ')[0]}!</h1>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <StatCard
              title="Current Hostel"
              value={MOCK_CURRENT_HOSTEL.room}
              icon={<IconBedDouble className="w-6 h-6 text-blue-600" />}
              color="bg-blue-100"
            />
            <StatCard
              title="Rent Due"
              value={MOCK_CURRENT_HOSTEL.rentDueDate}
              icon={<IconCalendar className="w-6 h-6 text-green-600" />}
              color="bg-green-100"
            />
            <StatCard
              title="Maintenance Tickets"
              value={MOCK_COMPLAINTS.filter(c => c.status !== 'Completed').length}
              icon={<IconWrench className="w-6 h-6 text-yellow-600" />}
              color="bg-yellow-100"
            />
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div className="lg:col-span-2 space-y-6">
              {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
              <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
                <h2 className="text-xl font-semibold mb-4 text-white">My Hostel Information</h2>
                <div className="space-y-3 text-gray-200">
                  <p><span className="font-medium text-white">Hostel:</span> {MOCK_CURRENT_HOSTEL.name}</p>
                  <p><span className="font-medium text-white">Room Number:</span> {MOCK_CURRENT_HOSTEL.room}</p>
                  <p><span className="font-medium text-white">Rent Status:</span> 
                    <span className={`ml-2 px-3 py-1 rounded-full text-xs font-semibold ${rentStatusColor}`}>
                      {MOCK_CURRENT_HOSTEL.rentStatus}
                    </span>
                  </p>
                  <p><span className="font-medium text-white">Next Due Date:</span> {MOCK_CURRENT_HOSTEL.rentDueDate}</p>
                </div>
                <div className="mt-6 flex space-x-4">
                  <button onClick={() => setCurrentPage('rent')} disabled={MOCK_CURRENT_HOSTEL.rentStatus === 'Paid'} className="flex items-center bg-gray-900 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-700 transition-all disabled:bg-gray-500" >
                    <IconDollarSign className="w-5 h-5 mr-2" /> Pay Rent
                  </button>
                  <button onClick={() => setCurrentPage('complaints')} className="flex items-center bg-gray-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-700 transition-all" >
                    <IconWrench className="w-5 h-5 mr-2" /> File Complaint
                  </button>
                </div>
              </div>

              {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
              <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
                <h2 className="text-xl font-semibold mb-4 text-white">Monthly Expenses</h2>
                <div className="flex items-end justify-between h-48 space-x-2">
                  {chartData.map((data, index) => (
                    <div key={index} className="flex flex-col items-center flex-1">
                      <div className="w-full bg-blue-500 rounded-t-lg hover:bg-blue-600 transition-all" style={{ height: `${data.expenses}%` }} title={`$${data.expenses}`} ></div>
                      <span className="text-xs font-medium text-gray-200 mt-2">{data.month}</span>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
            <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
              <h2 className="text-xl font-semibold mb-4 text-white">Find a New Hostel</h2>
              <p className="text-gray-200 mb-6">Explore hostels in different areas.</p>
              <div className="grid grid-cols-2 md:grid-cols-2 gap-4">
                {MOCK_AREAS.map(area => (
                  <button key={area.id} onClick={() => setCurrentPage('hostelList')} className="flex flex-col items-center justify-center p-4 bg-white/10 rounded-lg border border-white/20 hover:shadow-md hover:bg-white/20 transition-all" >
                    <IconMapPin className="w-8 h-8 text-blue-400 mb-2" />
                    <span className="font-medium text-white">{area.name}</span>
                  </button>
                ))}
              </div>
            </div>
          </div>
        </div>
      );
    };

    // HostelListView restyled for dark brown frosted glass
    const HostelListView = ({ setCurrentPage, setSelectedHostelId }) => {
      const [searchQuery, setSearchQuery] = useState('');
      const [minPrice, setMinPrice] = useState(0);
      const [maxPrice, setMaxPrice] = useState(600);
      const [ratingFilter, setRatingFilter] = useState(0);

      const filteredHostels = MOCK_HOSTELS.filter(hostel => {
        const matchesSearch = hostel.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                              hostel.area.toLowerCase().includes(searchQuery.toLowerCase()) ||
                              hostel.description.toLowerCase().includes(searchQuery.toLowerCase());
        const matchesPrice = hostel.price >= minPrice && hostel.price <= maxPrice;
        const matchesRating = hostel.rating >= ratingFilter;

        return matchesSearch && matchesPrice && matchesRating;
      });

      return (
        <div className="space-y-8">
          <h1 className="text-3xl font-bold text-white">Available Hostels</h1>

          {/* Search and Filter Card - Changed to bg-amber-900/95 */}
          <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
            <h2 className="text-xl font-semibold mb-4 text-white">Filter Hostels</h2>
            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
              <div className="md:col-span-2">
                <label htmlFor="search" className="block text-sm font-medium text-gray-300 mb-2">Search by Name/Area</label>
                <div className="relative">
                  <IconSearch className="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" />
                  <input
                    type="text"
                    id="search"
                    placeholder="Search hostel..."
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    className="w-full pl-10 pr-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
              </div>
              <div>
                <label htmlFor="price-range" className="block text-sm font-medium text-gray-300 mb-2">Price Range: ${minPrice} - ${maxPrice}</label>
                <input
                  type="range"
                  id="price-range"
                  min="0"
                  max="600"
                  value={maxPrice}
                  onChange={(e) => setMaxPrice(Number(e.target.value))}
                  className="w-full h-2 bg-white/30 rounded-lg appearance-none cursor-pointer range-lg"
                />
              </div>
              <div>
                <label htmlFor="rating" className="block text-sm font-medium text-gray-300 mb-2">Min Rating: {ratingFilter.toFixed(1)} Stars</label>
                <input
                  type="range"
                  id="rating"
                  min="0"
                  max="5"
                  step="0.1"
                  value={ratingFilter}
                  onChange={(e) => setRatingFilter(Number(e.target.value))}
                  className="w-full h-2 bg-white/30 rounded-lg appearance-none cursor-pointer range-lg"
                />
              </div>
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            {filteredHostels.length > 0 ? (
              filteredHostels.map(hostel => (
                // Individual Hostel Card - uses the darker bg-amber-900/95
                <div key={hostel.id} className="bg-coffeeBase/95 backdrop-blur-sm border border-white/20 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300">
                  <img src={hostel.image} alt={hostel.name} className="w-full h-40 object-cover" onError={(e) => { e.target.src = 'https://placehold.co/400x200/444444/CFCFCF?text=Hostel+Image'; }} />
                  <div className="p-4">
                    <div className="flex justify-between items-start mb-2">
                      <span className="text-sm font-semibold text-gray-300 flex items-center">
                        <IconMapPin className="w-4 h-4 mr-1 text-red-400" />
                        {hostel.area}
                      </span>
                      <span className={`px-3 py-1 text-xs rounded-full font-bold ${hostel.available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>
                        {hostel.available ? 'Available' : 'Full'}
                      </span>
                    </div>
                    <h3 className="text-xl font-bold text-white mb-2">{hostel.name}</h3>
                    <div className="flex justify-between items-center">
                      <div className="text-lg font-bold text-white">
                        {hostel.price}<span className="text-sm font-normal text-gray-300">/month</span>
                      </div>
                      <div className="flex items-center">
                        <span className="text-yellow-500">&#9733;</span>
                        <span className="ml-1 text-white font-medium">{hostel.rating}</span>
                      </div>
                    </div>
                    <button
                      // Change button color to black/dark gray
                      className="mt-4 w-full bg-gray-900 text-white py-2 rounded-lg font-medium hover:bg-gray-700 transition-all disabled:bg-gray-400"
                      disabled={!hostel.available}
                      onClick={() => {
                        setSelectedHostelId(hostel.id);
                        setCurrentPage('hostelDetail');
                      }}
                    >
                      {hostel.available ? 'View Details' : 'Notify Me'}
                    </button>
                  </div>
                </div>
              ))
            ) : (
              <p className="text-gray-200 col-span-full text-center">No hostels found matching your search.</p>
            )}
          </div>
        </div>
      );
    };

    // HostelDetailView restyled for dark brown frosted glass
    const HostelDetailView = ({ hostelId, setCurrentPage, setSelectedHostelId }) => {
      const hostel = MOCK_HOSTELS.find(h => h.id === hostelId);

      if (!hostel) {
        return (
          // Card changed to bg-amber-900/95 for a darker, less transparent brown box
          <div className="p-8 bg-coffeeBase/95 backdrop-blur-lg border border-white/20 text-white rounded-xl">
            <p>Hostel not found.</p>
            <button onClick={() => setCurrentPage('hostelList')} className="mt-4 text-blue-400 hover:underline"> Go back to Hostel List </button>
          </div>
        );
      }

      return (
        <div className="space-y-8">
          <button onClick={() => setCurrentPage('hostelList')} className="flex items-center text-sm text-blue-400 hover:underline">
            <IconChevronLeft className="w-4 h-4 mr-1" /> Back to Hostel List
          </button>

          {/* Main container changed to bg-amber-900/95 for a darker, less transparent brown box */}
          <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 md:p-8 rounded-xl shadow-md">
            <h1 className="text-3xl font-bold text-white mb-6">{hostel.name}</h1>
            <img src={hostel.image} alt={hostel.name} className="w-full h-64 object-cover rounded-lg mb-6" onError={(e) => { e.target.src = 'https://placehold.co/800x400/444444/CFCFCF?text=Hostel+Image'; }} />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
              <div>
                <p className="text-sm font-medium text-gray-300">Monthly Price</p>
                <p className="text-2xl font-bold text-white">${hostel.price}</p>
              </div>
              <div>
                <p className="text-sm font-medium text-gray-300">Rating</p>
                <p className="text-2xl font-bold text-yellow-400 flex items-center">{hostel.rating} <span className="ml-1 text-base">&#9733;</span></p>
              </div>
              <div>
                <p className="text-sm font-medium text-gray-300">Status</p>
                <span className={`px-4 py-1 rounded-full text-lg font-bold ${hostel.available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>
                  {hostel.available ? 'Available' : 'Full'}
                </span>
              </div>
            </div>

            <h2 className="text-xl font-semibold text-white mb-2">Description</h2>
            <p className="text-gray-200 mb-6">{hostel.description}</p>

            <h2 className="text-xl font-semibold text-white mb-2">Key Amenities</h2>
            <ul className="grid grid-cols-2 gap-3 text-gray-200 list-disc list-inside">
              {hostel.amenities.map((amenity, index) => (
                <li key={index} className="flex items-center">
                  <IconCheck className="w-4 h-4 mr-2 text-green-400" /> {amenity}
                </li>
              ))}
            </ul>

            <button
              // ** CRITICAL CHANGE (Line 480 approximately) **
              // Now performs a full browser redirect to the nid.php file
              onClick={() => window.location.href = 'nid.php'} 
              // ** END CRITICAL CHANGE **
              // Change button color to black/dark gray
              className="mt-8 w-full md:w-auto bg-gray-900 text-white py-3 px-6 rounded-lg text-lg font-medium hover:bg-gray-700 transition-all disabled:bg-gray-400"
              disabled={!hostel.available}
            >
              {hostel.available ? 'Book Now' : 'Join Waitlist'}
            </button>
          </div>
        </div>
      );
    };

    // ComplaintView restyled for dark brown frosted glass
    const ComplaintView = ({ setCurrentPage }) => {
      const getStatusColor = (status) => {
        switch (status) {
          case 'In Progress': return 'bg-yellow-100 text-yellow-700';
          case 'Pending': return 'bg-red-100 text-red-700';
          case 'Completed': return 'bg-green-100 text-green-700';
          default: return 'bg-gray-100 text-gray-700';
        }
      };

      return (
        <div className="space-y-8">
          <button onClick={() => setCurrentPage('dashboard')} className="flex items-center text-sm text-blue-400 hover:underline">
            <IconChevronLeft className="w-4 h-4 mr-1" /> Back to Dashboard
          </button>
          <h1 className="text-3xl font-bold text-white">Complaints & Repairs</h1>
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
            <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
              <h2 className="text-2xl font-bold text-white mb-4">File a New Complaint</h2>
              <form className="space-y-4">
                <div>
                  <label htmlFor="title" className="block text-sm font-medium text-gray-300 mb-2">Issue Title</label>
                  <input type="text" id="title" placeholder="e.g., Leaky faucet" className="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                </div>
                <div>
                  <label htmlFor="details" className="block text-sm font-medium text-gray-300 mb-2">Details</label>
                  <textarea id="details" rows="4" placeholder="Describe the issue and location (e.g., Room A-203 bathroom)." className="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
                <button 
                  type="submit" 
                  // Change button color to black/dark gray
                  className="w-full bg-gray-900 text-white py-2 rounded-lg font-medium hover:bg-gray-700 transition-all"
                > 
                  Submit Complaint 
                </button>
              </form>
            </div>

            {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
            <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
              <h2 className="text-2xl font-bold text-white mb-4">My Complaint History</h2>
              {MOCK_COMPLAINTS.length > 0 ? (
                <ul className="space-y-3">
                  {MOCK_COMPLAINTS.map(complaint => (
                    <li key={complaint.id} className="flex justify-between items-center p-4 bg-gray-800/20 rounded-lg border border-white/10">
                      <div className="flex-1 min-w-0">
                        <div className="font-semibold text-white truncate">{complaint.title}</div>
                        <div className="text-sm text-gray-400">{complaint.date}</div>
                      </div>
                      <span className={`px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(complaint.status)} ml-4`}>
                        {complaint.status}
                      </span>
                    </li>
                  ))}
                </ul>
              ) : (
                <p className="text-gray-400">No complaints filed yet.</p>
              )}
            </div>
          </div>
        </div>
      );
    };


    // RentView restyled for dark brown frosted glass
    const RentView = ({ setCurrentPage }) => {
      const rentStatusColor = MOCK_CURRENT_HOSTEL.rentStatus === 'Paid'
        ? 'bg-green-100 text-green-700'
        : 'bg-red-100 text-red-700';

      const getStatusColor = (status) => {
        return status === 'Paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
      };

      return (
        <div className="space-y-8">
          <button onClick={() => setCurrentPage('dashboard')} className="flex items-center text-sm text-blue-400 hover:underline">
            <IconChevronLeft className="w-4 h-4 mr-1" /> Back to Dashboard
          </button>
          <h1 className="text-3xl font-bold text-white">Rent & Billing</h1>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
            <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
              <h2 className="text-2xl font-bold text-white mb-4">Current Billing Cycle</h2>
              <div className="space-y-4">
                <div className="flex justify-between border-b border-white/20 pb-2">
                  <span className="text-gray-300">Hostel Rent:</span>
                  <span className="font-bold text-white">${MOCK_CURRENT_HOSTEL.price}</span>
                </div>
                <div className="flex justify-between border-b border-white/20 pb-2">
                  <span className="text-gray-300">Due Date:</span>
                  <span className="font-bold text-white">{MOCK_CURRENT_HOSTEL.rentDueDate}</span>
                </div>
                <div className="flex justify-between border-b border-white/20 pb-2">
                  <span className="text-gray-300">Status:</span>
                  <span className={`px-3 py-1 rounded-full text-sm font-semibold ${rentStatusColor}`}>
                    {MOCK_CURRENT_HOSTEL.rentStatus}
                  </span>
                </div>
              </div>
              <button 
                // Change button color to black/dark gray
                className="mt-6 w-full bg-gray-900 text-white py-2 rounded-lg font-medium hover:bg-gray-700 transition-all disabled:bg-gray-500" 
                disabled={MOCK_CURRENT_HOSTEL.rentStatus === 'Paid'} 
              >
                <IconDollarSign className="w-5 h-5 mr-2" /> Pay Now
              </button>
            </div>

            {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
            <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
              <h2 className="text-2xl font-bold text-white mb-6">Rent Payment History</h2>
              <ul className="space-y-3">
                {MOCK_RENT_HISTORY.map(rent => (
                  <li key={rent.id} className="flex justify-between items-center p-4 bg-gray-800/20 rounded-lg border border-white/10">
                    <div className="font-semibold text-white">{rent.month}</div>
                    <div className="flex items-center space-x-4">
                      <span className="text-lg font-bold text-white">${rent.amount}.00</span>
                      <span className={`px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(rent.status)}`}>
                        {rent.status}
                      </span>
                    </div>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        </div>
      );
    };

    // SecurityView restyled for darker brown frosted glass
    const SecurityView = ({ setCurrentPage }) => {
      return (
        <div className="space-y-8">
          <button onClick={() => setCurrentPage('dashboard')} className="flex items-center text-sm text-blue-400 hover:underline">
            <IconChevronLeft className="w-4 h-4 mr-1" /> Back to Dashboard
          </button>
          <h1 className="text-3xl font-bold text-white">Security & Safety</h1>
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div className="space-y-8">
              {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
              <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
                <h2 className="text-2xl font-bold text-white mb-4">Emergency Contacts</h2>
                <ul className="space-y-3">
                  <li className="flex justify-between">
                    <span className="font-medium text-gray-200">Hostel Warden (Mr. Alam)</span>
                    <span className="font-bold text-white">+880 1700-000111</span>
                  </li>
                  <li className="flex justify-between">
                    <span className="font-medium text-gray-200">Front Security Desk (24/7)</span>
                    <span className="font-bold text-white">Ext: 001</span>
                  </li>
                  <li className="flex justify-between">
                    <span className="font-medium text-gray-200">Local Police Station</span>
                    <span className="font-bold text-white">999</span>
                  </li>
                  <li className="flex justify-between">
                    <span className="font-medium text-gray-200">Ambulance Service</span>
                    <span className="font-bold text-white">1090</span>
                  </li>
                </ul>
              </div>

              {/* Card changed to bg-amber-900/95 for a darker, less transparent brown box */}
              <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md">
                <h2 className="text-2xl font-bold text-white mb-4">Security Policy Summary</h2>
                <ul className="space-y-3 text-gray-200 list-disc list-inside">
                  <li>Curfew is at 11:00 PM (Lobby access remains open).</li>
                  <li>Guests must be signed in at the front desk before 10:00 PM.</li>
                  <li>No smoking inside the building.</li>
                  <li>Report suspicious activity immediately to the Warden.</li>
                </ul>
                <button className="mt-6 text-blue-400 hover:underline">
                  Read Full Security Manual
                </button>
              </div>
            </div>

            <div className="lg:col-span-1">
              {/* Card for CCTV/Access log - Changed to bg-amber-900/95 */}
              <div className="bg-coffeeBase/95 backdrop-blur-lg border border-white/20 p-6 rounded-xl shadow-md h-full">
                <h2 className="text-2xl font-bold text-white mb-4">Recent Access Log (Room A-203)</h2>
                <ul className="space-y-3 text-sm">
                  <li className="flex justify-between text-gray-200 border-b border-white/10 pb-2">
                    <span className="font-medium">27 Nov 2025</span>
                    <span className="font-bold text-white">1:15 AM - OUT</span>
                  </li>
                  <li className="flex justify-between text-gray-200 border-b border-white/10 pb-2">
                    <span className="font-medium">26 Nov 2025</span>
                    <span className="font-bold text-white">10:40 PM - IN</span>
                  </li>
                  <li className="flex justify-between text-gray-200 border-b border-white/10 pb-2">
                    <span className="font-medium">26 Nov 2025</span>
                    <span className="font-bold text-white">8:00 AM - OUT</span>
                  </li>
                  <li className="flex justify-between text-gray-200 border-b border-white/10 pb-2">
                    <span className="font-medium">25 Nov 2025</span>
                    <span className="font-bold text-white">11:59 PM - IN</span>
                  </li>
                  <li className="flex justify-between text-gray-200 border-b border-white/10 pb-2">
                    <span className="font-medium">25 Nov 2025</span>
                    <span className="font-bold text-white">4:30 PM - OUT</span>
                  </li>
                </ul>
                <button className="mt-6 text-blue-400 hover:underline">
                  View Full History
                </button>
              </div>
            </div>
          </div>
        </div>
      );
    };


    // --- Main Application Component (Container) ---
    function App() {
      const [currentPage, setCurrentPage] = useState('dashboard');
      const [selectedHostelId, setSelectedHostelId] = useState(null);

      const renderPage = () => {
        switch (currentPage) {
          case 'dashboard':
            return <DashboardView setCurrentPage={setCurrentPage} />;
          case 'hostelList':
            return <HostelListView setCurrentPage={setCurrentPage} setSelectedHostelId={setSelectedHostelId} />;
          case 'hostelDetail':
            return <HostelDetailView hostelId={selectedHostelId} setCurrentPage={setCurrentPage} setSelectedHostelId={setSelectedHostelId} />;
          case 'complaints':
            return <ComplaintView setCurrentPage={setCurrentPage} />;
          case 'rent':
            return <RentView setCurrentPage={setCurrentPage} />;
          // ** CHANGE 3: Removed case 'nid' **
          case 'security':
            return <SecurityView setCurrentPage={setCurrentPage} />;
            
          default:
            return <DashboardView setCurrentPage={setCurrentPage} />;
        }
      };
      
      return (
        // Changed layout from flex to block
        <div className="min-h-screen font-inter">
          
          {/* Added the new TopNavbar component */}
          <TopNavbar currentPage={currentPage} setCurrentPage={setCurrentPage} />

          {/* Page Content - Renders directly on body background */}
          <main className="max-w-7xl mx-auto p-4 md:p-8">
            {renderPage()}
          </main>

        </div>
      );
    }
    // --- END HEAVILY MODIFIED ---


    // --- Mount the App ---
    const rootElement = document.getElementById('root');
    const root = ReactDOM.createRoot(rootElement);
    root.render(<App />);

  </script>
</body>
</html>