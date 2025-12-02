<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect them to the login page
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">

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
  <script src="https://unpkg.com/lucide@latest"></script>
  
  <style>
    /* Using Inter font from Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    
    /* --- GLASSMORHISM STYLES START --- */
    :root {
        /* New Dark Blue and Black Colors */
        --color-solid-dark-blue: #191970; /* New SOLID Dark Blue for cards */
        --color-dark-black: #000000;
        --color-nav-bg: rgba(25, 25, 112, 0.9); /* Dark Blue semi-transparent for nav */
    }

    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      color: #333;
      /* Your background image styles (Kept as requested) */
      background-image: url('jihan7.jpg'); 
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
    }

    /* Custom CSS for the Frosted Glass effect (Glassmorphism) on the Navbar */
    .glass-nav {
        backdrop-filter: blur(15px) saturate(200%); 
        -webkit-backdrop-filter: blur(15px) saturate(200%);
        background-color: var(--color-nav-bg); 
        border: 1px solid rgba(255, 255, 255, 0.2); 
        box-shadow: 0 6px 16px 0 rgba(0, 0, 0, 0.3);
    }
    
    /* Styling for the content cards (Now Solid Dark Blue with glass effect) */
    .glass-card {
        background-color: var(--color-solid-dark-blue); 
        border: 1px solid rgba(255, 255, 255, 0.2); 
        border-radius: 1.25rem; 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        color: #ffffff; /* Default text color for cards is white */
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6); 
    }
    
    /* Ensure key text within cards remains visible and white */
    .glass-card h1, .glass-card h2, .glass-card h3, .glass-card p {
        color: #ffffff;
    }
    
    /* Change all colored icons inside glass cards to white */
    .glass-card [data-lucide] {
        color: #ffffff;
    }

    /* Change primary button styles to dark black */
    .btn-primary { 
        background-color: var(--color-dark-black); 
        color: white; 
    }
    .btn-primary:hover { 
        background-color: #333333; 
    }
    
    /* Navigation Active Link Style */
    .nav-active {
        background-color: rgba(255, 255, 255, 0.95);
        color: var(--color-solid-dark-blue); 
        font-weight: 700;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Navigation Text/Icon Color (Default on dark background) */
    .glass-nav a {
        color: #ffffff; /* Default text white on dark nav */
    }
    .glass-nav a:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: #ffffff; 
    }

    /* Overwrite input and select styles for dark background */
    .glass-input {
        background-color: rgba(255, 255, 255, 0.1); /* Slightly transparent white */
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        placeholder: #cccccc;
    }
    /* --- GLASSMORHISM STYLES END --- */
    
    /* Hide the mobile menu when not active */
    .mobile-menu-hidden {
        transform: translateX(-100%);
    }

  </style>
</head>
<body>
  <div id="root"></div>

  <script type="text/babel">
    const { useState, useEffect } = React;

    // --- Components ---

    // 1. Navigation Bar (TopNavbar)
    const TopNavbar = ({ currentPage, setCurrentPage }) => {
      const [isMenuOpen, setIsMenuOpen] = useState(false);

      const navItems = [
        { id: 'dashboard', label: 'Dashboard', icon: 'LayoutDashboard' },
        { id: 'hostels', label: 'Hostels', icon: 'Building2' },
        { id: 'complaints', label: 'Complaints', icon: 'MessageCircleWarning' },
        { id: 'rent', label: 'Rent', icon: 'Wallet' },
        { id: 'nid', label: 'NID Access', icon: 'Fingerprint' },
        { id: 'security', label: 'Security', icon: 'ShieldCheck' },
      ];

      const NavLink = ({ item }) => (
        <a 
          href="#"
          onClick={() => {
            setCurrentPage(item.id);
            setIsMenuOpen(false); 
          }}
          className={`
            p-2 rounded-lg transition duration-150 text-sm sm:text-base flex items-center 
            ${currentPage === item.id 
              ? 'nav-active' 
              : 'hover:bg-white/20'
            }
          `}
        >
          <i data-lucide={item.icon} className="w-4 h-4 mr-1"></i> {item.label}
        </a>
      );

      return (
        <nav className="sticky top-0 z-50 p-4 glass-nav">
          <div className="max-w-7xl mx-auto flex justify-between items-center">
            {/* Logo/Title (Kept White for contrast on dark nav) */}
            <div className="text-xl font-bold text-white">HostelPro</div>
            
            {/* Desktop Navigation */}
            <div className="hidden md:flex flex-wrap space-x-4 font-semibold">
              {navItems.map(item => <NavLink key={item.id} item={item} />)}
            </div>

            {/* Mobile Menu Button */}
            <button 
                className="md:hidden text-white p-2 rounded-lg hover:bg-white/20 transition" 
                onClick={() => setIsMenuOpen(!isMenuOpen)}
                aria-expanded={isMenuOpen}
            >
                <i data-lucide={isMenuOpen ? 'X' : 'Menu'} className="w-6 h-6"></i>
            </button>
          </div>

          {/* Mobile Menu Drawer (Side Drawer) */}
          <div 
            className={`
              fixed top-0 left-0 h-full w-64 bg-gray-900 shadow-xl z-[60] p-4 
              transform transition-transform duration-300 ease-in-out md:hidden
              ${isMenuOpen ? 'translate-x-0' : 'mobile-menu-hidden'}
            `}
            style={{ 
                /* Apply same glass style to the mobile menu for consistency */
                backdropFilter: 'blur(15px) saturate(200%)', 
                backgroundColor: 'var(--color-nav-bg)' 
            }}
          >
            <div className="flex justify-between items-center mb-6 border-b border-white/20 pb-4">
                <div className="text-xl font-bold text-white">Navigation</div>
                <button className="text-white hover:text-gray-400" onClick={() => setIsMenuOpen(false)}>
                    <i data-lucide="X" className="w-6 h-6"></i>
                </button>
            </div>
            <div className="flex flex-col space-y-3 font-semibold text-white">
              {navItems.map(item => <NavLink key={item.id} item={item} />)}
            </div>
          </div>
          
          {/* Mobile Menu Overlay */}
          {isMenuOpen && (
              <div 
                  className="fixed inset-0 bg-black/50 z-50 md:hidden" 
                  onClick={() => setIsMenuOpen(false)}
              ></div>
          )}
        </nav>
      );
    };
    
    // 2. Dashboard View (Modified with glass-card)
    const DashboardView = ({ setCurrentPage }) => {
        useEffect(() => {
            lucide.createIcons(); // Initialize Lucide icons
        }, []);

        const cards = [
            { id: 'hostels', title: 'Total Hostels', value: '4', icon: 'Building2', color: 'bg-indigo-600', buttonLabel: 'View Hostels' },
            { id: 'students', title: 'Total Students', value: '1,245', icon: 'Users', color: 'bg-green-600', buttonLabel: 'View Students' },
            { id: 'complaints', title: 'Pending Complaints', value: '14', icon: 'MessageCircleWarning', color: 'bg-yellow-600', buttonLabel: 'View Complaints' },
            { id: 'rent', title: 'Overdue Rent', value: '25', icon: 'Wallet', color: 'bg-red-600', buttonLabel: 'Manage Rent' },
        ];

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Hall Administration Dashboard
                </h1>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {cards.map(card => (
                        // *** APPLIED glass-card CLASS HERE ***
                        <div key={card.id} className="glass-card p-6 rounded-xl shadow-lg hover:shadow-xl">
                            <div className="flex items-center space-x-4">
                                <i data-lucide={card.icon} className="w-8 h-8 text-white"></i>
                                <h2 className="text-xl font-semibold text-white">{card.title}</h2>
                            </div>
                            <p className="mt-4 text-4xl font-bold text-white">{card.value}</p>
                            <p className="mt-1 text-sm text-gray-300">Last updated: 5 mins ago</p>
                            <button 
                                className="mt-4 w-full py-2 btn-primary text-white font-medium rounded-lg transition transform hover:scale-[1.02] active:scale-[0.98]" 
                                onClick={() => setCurrentPage(card.id)}
                            >
                                {card.buttonLabel}
                            </button>
                        </div>
                    ))}
                </div>

                {/* Example Recent Activities Card */}
                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl">
                    <h2 className="text-2xl font-bold mb-4 text-white flex items-center">
                        <i data-lucide="Activity" className="w-6 h-6 mr-2"></i> Recent Activity
                    </h2>
                    <ul className="space-y-3 text-gray-300">
                        <li className="p-3 bg-white/10 rounded-lg">New student registered in Hostel A (Room 101).</li>
                        <li className="p-3 bg-white/10 rounded-lg">Complaint P1002 resolved by Security.</li>
                        <li className="p-3 bg-white/10 rounded-lg">Rent payment reminder sent to 25 students.</li>
                    </ul>
                </div>
            </div>
        );
    };

    // 3. Hostel List View (Modified with glass-card)
    const HostelListView = ({ setCurrentPage, setSelectedHostelId }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);

        const hostels = [
            { id: 1, name: 'Hostel A', rooms: 150, capacity: 600, occupancy: 580, status: '97% Full', color: 'bg-yellow-600' },
            { id: 2, name: 'Hostel B', rooms: 120, capacity: 480, occupancy: 400, status: '83% Full', color: 'bg-green-600' },
            { id: 3, name: 'Hostel C', rooms: 100, capacity: 400, occupancy: 150, status: '37% Full', color: 'bg-blue-600' },
            { id: 4, name: 'Hostel D (New)', rooms: 80, capacity: 320, occupancy: 50, status: '15% Full', color: 'bg-red-600' },
        ];

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="Building2" className="w-8 h-8 mr-3"></i> Hostel List
                </h1>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {hostels.map(hostel => (
                        // *** APPLIED glass-card CLASS HERE ***
                        <div key={hostel.id} className="glass-card p-6 rounded-xl shadow-lg hover:shadow-xl">
                            <h2 className="text-2xl font-bold mb-4 text-white flex justify-between items-center">
                                {hostel.name}
                                <span className="text-base font-semibold p-1 px-3 rounded-full bg-white/20 text-white">{hostel.status}</span>
                            </h2>
                            <div className="space-y-2 text-gray-300">
                                <p>Total Rooms: <span className="font-semibold text-white">{hostel.rooms}</span></p>
                                <p>Total Capacity: <span className="font-semibold text-white">{hostel.capacity}</span></p>
                                <p>Current Occupancy: <span className="font-semibold text-white">{hostel.occupancy}</span></p>
                            </div>
                            <div className="mt-4 flex space-x-4">
                                <button 
                                    className="py-2 px-4 flex-1 btn-primary text-white font-medium rounded-lg transition" 
                                    onClick={() => {
                                        setSelectedHostelId(hostel.id);
                                        setCurrentPage('hostelDetail');
                                    }}
                                >
                                    View Details
                                </button>
                                <button 
                                    className="py-2 px-4 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition"
                                >
                                    <i data-lucide="Edit" className="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        );
    };

    // 4. Hostel Detail View (Modified with glass-card)
    const HostelDetailView = ({ hostelId, setCurrentPage, setSelectedHostelId }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);

        const mockHostel = {
            id: hostelId,
            name: `Hostel ${String.fromCharCode(64 + hostelId)}`,
            manager: 'Mr. Ali Khan',
            contact: '01XXXXXXXXX',
            address: 'Main Campus East Wing',
            rooms: 150,
            occupancy: 580,
            emptyBeds: 20,
            recentEvents: ['Fire drill conducted (Oct 24)', 'New CCTV installed in lobby (Nov 15)'],
            studentList: ['Student 1001', 'Student 1002', 'Student 1003', 'Student 1004'],
        };

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="Building2" className="w-8 h-8 mr-3"></i> {mockHostel.name} Details
                </h1>
                
                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl">
                    <h2 className="text-2xl font-bold mb-4 border-b border-white/20 pb-2 text-white flex items-center">
                        <i data-lucide="Info" className="w-6 h-6 mr-2"></i> General Information
                    </h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-300">
                        <p>Manager: <span className="font-semibold text-white">{mockHostel.manager}</span></p>
                        <p>Contact: <span className="font-semibold text-white">{mockHostel.contact}</span></p>
                        <p className="md:col-span-2">Address: <span className="font-semibold text-white">{mockHostel.address}</span></p>
                    </div>
                    <div className="mt-6 flex space-x-4">
                        <button className="py-2 px-4 btn-primary transition">Edit Info</button>
                        <button className="py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">View Logs</button>
                    </div>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {/* *** APPLIED glass-card CLASS HERE *** */}
                    <div className="glass-card p-6 rounded-xl shadow-xl">
                        <h3 className="text-xl font-bold mb-3 text-white flex items-center">
                            <i data-lucide="Bed" className="w-5 h-5 mr-2"></i> Occupancy
                        </h3>
                        <p className="text-4xl font-bold text-white mb-2">{mockHostel.occupancy}</p>
                        <p className="text-sm text-gray-300">Occupied Beds / Total Beds ({mockHostel.rooms * 4})</p>
                        <p className="text-lg font-semibold mt-3 text-green-300">Empty Beds: {mockHostel.emptyBeds}</p>
                    </div>

                    {/* *** APPLIED glass-card CLASS HERE *** */}
                    <div className="glass-card p-6 rounded-xl shadow-xl md:col-span-2">
                        <h3 className="text-xl font-bold mb-3 text-white flex items-center">
                            <i data-lucide="ListOrdered" className="w-5 h-5 mr-2"></i> Recent Events
                        </h3>
                        <ul className="space-y-2 text-gray-300">
                            {mockHostel.recentEvents.map((event, index) => (
                                <li key={index} className="p-2 bg-white/10 rounded-lg">{event}</li>
                            ))}
                        </ul>
                        <button className="mt-4 py-2 px-4 btn-primary transition w-full">View All Events</button>
                    </div>
                </div>

                <button 
                    className="py-2 px-6 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition"
                    onClick={() => setCurrentPage('hostels')}
                >
                    Back to Hostel List
                </button>
            </div>
        );
    };

    // 5. Complaint View (Modified with glass-card)
    const ComplaintView = ({ setCurrentPage }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);
        
        const mockComplaints = [
            { id: 'C001', student: 'Riad Hossain', room: 'A-101', date: '2025-11-20', subject: 'Leaking faucet in bathroom.', status: 'Pending' },
            { id: 'C002', student: 'Nabila Karim', room: 'B-205', date: '2025-11-18', subject: 'Loud noise after 10 PM.', status: 'Resolved' },
            { id: 'C003', student: 'Saif Ahmed', room: 'C-310', date: '2025-11-21', subject: 'Wi-Fi outage in the common room.', status: 'In Progress' },
        ];

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="MessageCircleWarning" className="w-8 h-8 mr-3"></i> Complaint Management
                </h1>

                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl">
                    <h2 className="text-2xl font-bold mb-4 border-b border-white/20 pb-2 text-white">All Complaints</h2>
                    
                    <div className="mb-4 flex space-x-4">
                        <button className="py-2 px-4 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition">Pending (2)</button>
                        <button className="py-2 px-4 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">Resolved (15)</button>
                        <button className="py-2 px-4 btn-primary transition">New Complaint</button>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-white/20">
                            <thead className="bg-white/10 text-white">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Student/Room</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Subject</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/20 text-white">
                                {mockComplaints.map(c => (
                                    <tr key={c.id} className="hover:bg-white/10">
                                        <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">{c.id}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">{c.student} ({c.room})</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">{c.subject}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">
                                            <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                                                c.status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                c.status === 'Resolved' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'
                                            }`}>
                                                {c.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="#" className="text-white hover:text-gray-300">View/Update</a>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        );
    };

    // 6. Rent View (Modified with glass-card)
    const RentView = ({ setCurrentPage }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);
        
        const mockPayments = [
            { student: 'Alice Johnson', hostel: 'A', room: '101', amount: 'BDT 5000', due: '2025-11-30', status: 'Paid' },
            { student: 'Bob Smith', hostel: 'B', room: '205', amount: 'BDT 5500', due: '2025-11-15', status: 'Overdue' },
            { student: 'Charlie Brown', hostel: 'C', room: '310', amount: 'BDT 4800', due: '2025-11-30', status: 'Pending' },
        ];

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="Wallet" className="w-8 h-8 mr-3"></i> Rent Management
                </h1>

                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl">
                    <h2 className="text-2xl font-bold mb-4 border-b border-white/20 pb-2 text-white">Payment Status</h2>

                    <div className="grid grid-cols-3 gap-4 mb-6">
                        {/* *** APPLIED glass-card CLASS HERE *** */}
                        <div className="glass-card p-4 text-center">
                            <p className="text-2xl font-bold text-green-300">95%</p>
                            <p className="text-sm text-gray-300">On-Time Payments</p>
                        </div>
                        {/* *** APPLIED glass-card CLASS HERE *** */}
                        <div className="glass-card p-4 text-center">
                            <p className="text-2xl font-bold text-yellow-300">25</p>
                            <p className="text-sm text-gray-300">Overdue Students</p>
                        </div>
                        {/* *** APPLIED glass-card CLASS HERE *** */}
                        <div className="glass-card p-4 text-center">
                            <p className="text-2xl font-bold text-white">BDT 13,000</p>
                            <p className="text-sm text-gray-300">Total Overdue</p>
                        </div>
                    </div>

                    <h3 className="text-xl font-semibold mb-3 text-white">Recent Transactions</h3>
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-white/20">
                            <thead className="bg-white/10 text-white">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Student</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Room</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Amount</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Due Date</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/20 text-white">
                                {mockPayments.map((p, index) => (
                                    <tr key={index} className="hover:bg-white/10">
                                        <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">{p.student}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">{p.hostel}-{p.room}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">{p.amount}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">{p.due}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm">
                                            <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                                                p.status === 'Paid' ? 'bg-green-100 text-green-800' : 
                                                p.status === 'Overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'
                                            }`}>
                                                {p.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <button className="mt-6 py-2 px-6 btn-primary transition w-full">Send Rent Reminders</button>
                </div>
            </div>
        );
    };
    
    // 7. NID Access View (Modified with glass-card)
    const NidAccessView = ({ setCurrentPage }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);
        
        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="Fingerprint" className="w-8 h-8 mr-3"></i> NID Access & Verification
                </h1>

                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl max-w-lg mx-auto">
                    <h2 className="text-2xl font-bold mb-4 border-b border-white/20 pb-2 text-white">Verify Student Identity</h2>
                    <p className="mb-4 text-gray-300">Enter NID number to fetch and verify student information against official records.</p>
                    
                    <form className="space-y-4">
                        <div>
                            <label className="block text-sm font-medium text-white mb-1">NID Number</label>
                            <input 
                                type="text" 
                                placeholder="Enter 10-digit NID" 
                                required 
                                className="w-full p-3 rounded-lg glass-input focus:ring focus:ring-white/50"
                            />
                        </div>
                        <button type="submit" className="w-full py-2 btn-primary transition">Verify NID</button>
                    </form>
                    
                    <div className="mt-6 p-4 bg-white/10 rounded-lg border border-white/20">
                        <p className="font-semibold text-white">Verification Status:</p>
                        <p className="text-green-300">Status: Waiting for input...</p>
                    </div>
                </div>
                
                {/* *** APPLIED glass-card CLASS HERE *** */}
                <div className="glass-card p-6 rounded-xl shadow-xl">
                    <h2 className="text-2xl font-bold mb-4 border-b border-white/20 pb-2 text-white">NID Access Log</h2>
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-white/20">
                            <thead className="bg-white/10 text-white">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date/Time</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">User</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Action</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/20 text-white">
                                <tr className="hover:bg-white/10">
                                    <td className="px-6 py-4 whitespace-nowrap text-sm">2025-11-28 09:30</td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm">Admin_1</td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm">Verified NID (P1005)</td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-green-300">Success</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        );
    };
    
    // 8. Security View (Modified with glass-card)
    const SecurityView = ({ setCurrentPage }) => {
        useEffect(() => {
            lucide.createIcons();
        }, []);
        
        const mockSecurityAlerts = [
            { time: '10:15 AM', location: 'Hostel A Main Gate', type: 'Unrecognized Key Card', status: 'Pending Review' },
            { time: 'Yesterday 11:30 PM', location: 'Hostel B Roof Access', type: 'Access Violation', status: 'Closed' },
        ];

        return (
            <div className="space-y-8">
                <h1 className="text-3xl sm:text-4xl font-extrabold text-white tracking-tight flex items-center">
                    <i data-lucide="ShieldCheck" className="w-8 h-8 mr-3"></i> Security & Access Control
                </h1>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* *** APPLIED glass-card CLASS HERE *** */}
                    <div className="glass-card p-6 rounded-xl shadow-xl">
                        <h2 className="text-2xl font-bold mb-4 text-white flex items-center">
                            <i data-lucide="Camera" className="w-6 h-6 mr-2"></i> Live Feeds
                        </h2>
                        <p className="text-gray-300 mb-4">View real-time security camera feeds.</p>
                        <button className="py-2 px-4 btn-primary transition w-full">Access CCTV Portal</button>
                    </div>

                    {/* *** APPLIED glass-card CLASS HERE *** */}
                    <div className="glass-card p-6 rounded-xl shadow-xl lg:col-span-2">
                        <h2 className="text-2xl font-bold mb-4 text-white flex items-center">
                            <i data-lucide="AlertTriangle" className="w-6 h-6 mr-2"></i> Active Security Alerts
                        </h2>
                        <ul className="space-y-3">
                            {mockSecurityAlerts.map((alert, index) => (
                                <li key={index} className="p-3 bg-red-800/50 rounded-lg flex justify-between items-center border border-red-500/50">
                                    <div>
                                        <p className="font-semibold text-white">{alert.type} at {alert.location}</p>
                                        <p className="text-sm text-gray-300">Time: {alert.time}</p>
                                    </div>
                                    <span className={`px-3 py-1 text-xs font-semibold rounded-full ${alert.status === 'Pending Review' ? 'bg-yellow-400 text-gray-900' : 'bg-green-400 text-gray-900'}`}>
                                        {alert.status}
                                    </span>
                                </li>
                            ))}
                        </ul>
                        <button className="mt-6 py-2 px-4 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition w-full">Review All Alerts</button>
                    </div>
                </div>
            </div>
        );
    };

    // --- Main Application Component ---
    const App = () => {
      const [currentPage, setCurrentPage] = useState('dashboard');
      const [selectedHostelId, setSelectedHostelId] = useState(null);

      useEffect(() => {
        lucide.createIcons();
      }, [currentPage]);

      const renderPage = () => {
        switch (currentPage) {
          case 'hostels':
            return <HostelListView setCurrentPage={setCurrentPage} setSelectedHostelId={setSelectedHostelId} />;
          case 'hostelDetail':
            return <HostelDetailView hostelId={selectedHostelId} setCurrentPage={setCurrentPage} setSelectedHostelId={setSelectedHostelId} />;
          case 'complaints':
            return <ComplaintView setCurrentPage={setCurrentPage} />;
          case 'rent':
            return <RentView setCurrentPage={setCurrentPage} />;
          case 'nid':
            return <NidAccessView setCurrentPage={setCurrentPage} />;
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

    // --- Create Lucide Icons once DOM is ready ---
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
  </script>
</body>
</html>