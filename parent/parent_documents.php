<?php
session_start();
require_once '../config/db_config.php';

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header('Location: login.php');
    exit();
}

// Sample documents data (in a real application, this would come from a database)
$documents = [
    [
        'id' => 1,
        'title' => 'School Handbook 2024',
        'description' => 'Complete school handbook with policies, rules, and guidelines for parents and students.',
        'category' => 'Policies',
        'file_size' => '2.5 MB',
        'upload_date' => '2024-01-15',
        'file_type' => 'pdf',
        'icon' => 'fas fa-book'
    ],
    [
        'id' => 2,
        'title' => 'Academic Calendar 2024-2025',
        'description' => 'Complete academic calendar with holidays, exam dates, and important events.',
        'category' => 'Academic',
        'file_size' => '1.2 MB',
        'upload_date' => '2024-01-10',
        'file_type' => 'pdf',
        'icon' => 'fas fa-calendar-alt'
    ],
    [
        'id' => 3,
        'title' => 'Parent-Teacher Communication Guidelines',
        'description' => 'Guidelines for effective communication between parents and teachers.',
        'category' => 'Communication',
        'file_size' => '800 KB',
        'upload_date' => '2024-01-08',
        'file_type' => 'pdf',
        'icon' => 'fas fa-comments'
    ],
    [
        'id' => 4,
        'title' => 'School Fee Structure 2024',
        'description' => 'Complete breakdown of school fees, payment schedules, and payment methods.',
        'category' => 'Financial',
        'file_size' => '1.8 MB',
        'upload_date' => '2024-01-05',
        'file_type' => 'pdf',
        'icon' => 'fas fa-dollar-sign'
    ],
    [
        'id' => 5,
        'title' => 'Health and Safety Policy',
        'description' => 'School health and safety policies, emergency procedures, and medical information.',
        'category' => 'Health & Safety',
        'file_size' => '1.5 MB',
        'upload_date' => '2024-01-03',
        'file_type' => 'pdf',
        'icon' => 'fas fa-shield-alt'
    ],
    [
        'id' => 6,
        'title' => 'Extracurricular Activities Guide',
        'description' => 'Information about available extracurricular activities, clubs, and sports programs.',
        'category' => 'Activities',
        'file_size' => '1.0 MB',
        'upload_date' => '2024-01-02',
        'file_type' => 'pdf',
        'icon' => 'fas fa-running'
    ]
];

// Get categories for filtering
$categories = array_unique(array_column($documents, 'category'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Documents - Kigali Little Stars</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff0f5;
            min-height: 100vh;
        }
        .header {
            background: #bb64b4;
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header .logo svg {
            width: 40px;
            height: 40px;
        }
        .header .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .header .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .header .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .logout-btn {
            background: #bb64b4;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #bd629f;
            transform: translateY(-2px);
        }
        
        .documents-container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: #fffbe0;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .documents-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-box {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .search-box:focus {
            outline: none;
            border-color: #bb64b4;
        }
        
        .category-filter {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 16px;
            background: white;
            transition: border-color 0.3s ease;
        }
        
        .category-filter:focus {
            outline: none;
            border-color: #bb64b4;
        }
        
        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .document-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(187, 100, 180, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }
        
        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(187, 100, 180, 0.15);
        }
        
        .document-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .document-icon {
            width: 50px;
            height: 50px;
            background: #fffbe0;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #bb64b4;
            font-size: 20px;
        }
        
        .document-title {
            color: #333;
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            line-height: 1.3;
        }
        
        .document-category {
            background: #bb64b4;
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .document-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .document-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 14px;
            color: #888;
        }
        
        .document-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #bb64b4;
            color: white;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-primary:hover {
            background: #bd629f;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .no-documents {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-documents i {
            font-size: 4em;
            color: #bb64b4;
            margin-bottom: 20px;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .documents-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-filter {
                flex-direction: column;
            }
            
            .documents-grid {
                grid-template-columns: 1fr;
            }
            
            .document-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <nav>
            <div class="logo">
                <svg width="40" height="40" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" fill="#fffbe0" stroke="#bb64b4" stroke-width="5"/>
                    <path d="M50 20a30 30 0 1 1 0 60 30 30 0 0 1 0-60z" fill="none" stroke="#bb64b4" stroke-width="5"/>
                    <circle cx="50" cy="50" r="15" fill="#bb64b4"/>
                    <path d="M50 35l-10 10 20 0 -10 10" stroke="#fffbe0" stroke-width="5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="nav-links">
                <a href="parent_dashboard.php">Dashboard</a>
                <a href="parent_messages.php">Messages</a>
                <a href="parent_profile.php">Profile</a>
                <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
            </div>
        </nav>
    </div>

    <div class="documents-container">
        <div class="welcome-section">
            <h1>School Documents</h1>
            <p>Access important school documents, policies, and information for parents.</p>
        </div>

        <div class="documents-header">
            <h2>Available Documents</h2>
            <div class="search-filter">
                <input type="text" id="searchInput" class="search-box" placeholder="Search documents..." onkeyup="filterDocuments()">
                <select id="categoryFilter" class="category-filter" onchange="filterDocuments()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="documents-grid" id="documentsGrid">
            <?php foreach ($documents as $doc): ?>
                <div class="document-card" data-title="<?php echo strtolower(htmlspecialchars($doc['title'])); ?>" data-category="<?php echo htmlspecialchars($doc['category']); ?>">
                    <div class="document-header">
                        <div class="document-icon">
                            <i class="<?php echo htmlspecialchars($doc['icon']); ?>"></i>
                        </div>
                        <div>
                            <h3 class="document-title"><?php echo htmlspecialchars($doc['title']); ?></h3>
                            <span class="document-category"><?php echo htmlspecialchars($doc['category']); ?></span>
                        </div>
                    </div>
                    
                    <p class="document-description"><?php echo htmlspecialchars($doc['description']); ?></p>
                    
                    <div class="document-meta">
                        <span><i class="fas fa-file-<?php echo htmlspecialchars($doc['file_type']); ?>"></i> <?php echo htmlspecialchars($doc['file_size']); ?></span>
                        <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($doc['upload_date'])); ?></span>
                    </div>
                    
                    <div class="document-actions">
                        <button class="btn btn-primary" onclick="downloadDocument(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['title']); ?>')">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="btn btn-secondary" onclick="previewDocument(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['title']); ?>')">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function filterDocuments() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            const documents = document.querySelectorAll('.document-card');
            
            documents.forEach(doc => {
                const title = doc.getAttribute('data-title');
                const category = doc.getAttribute('data-category');
                
                const matchesSearch = title.includes(searchTerm);
                const matchesCategory = !categoryFilter || category === categoryFilter;
                
                if (matchesSearch && matchesCategory) {
                    doc.style.display = 'block';
                } else {
                    doc.style.display = 'none';
                }
            });
        }
        
        function downloadDocument(id, title) {
            // Map document IDs to actual file paths
            const documentFiles = {
                1: '../documents/school_handbook_2024.txt',
                2: '../documents/academic_calendar_2024_2025.txt',
                3: '../documents/parent_teacher_communication.txt',
                4: '../documents/fee_structure_2024.txt',
                5: '../documents/health_safety_policy.txt',
                6: '../documents/extracurricular_activities.txt'
            };
            
            const filePath = documentFiles[id];
            if (filePath) {
                // Create a temporary link to download the file
                const link = document.createElement('a');
                link.href = filePath;
                link.download = title.replace(/\s+/g, '_').toLowerCase() + '.txt';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else {
                alert(`Downloading: ${title}\n\nFile will be downloaded shortly.`);
            }
        }
        
        function previewDocument(id, title) {
            // Map document IDs to actual file paths
            const documentFiles = {
                1: '../documents/school_handbook_2024.txt',
                2: '../documents/academic_calendar_2024_2025.txt',
                3: '../documents/parent_teacher_communication.txt',
                4: '../documents/fee_structure_2024.txt',
                5: '../documents/health_safety_policy.txt',
                6: '../documents/extracurricular_activities.txt'
            };
            
            const filePath = documentFiles[id];
            if (filePath) {
                // Fetch the document content
                fetch(filePath)
                    .then(response => response.text())
                    .then(content => {
                        showPreviewModal(title, content);
                    })
                    .catch(error => {
                        console.error('Error loading document:', error);
                        alert('Error loading document preview. Please try downloading the document instead.');
                    });
            } else {
                alert(`Preview not available for: ${title}\n\nPlease use the download button instead.`);
            }
        }
        
        function showPreviewModal(title, content) {
            // Create modal HTML
            const modalHTML = `
                <div id="previewModal" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 10000;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                ">
                    <div style="
                        background: white;
                        border-radius: 20px;
                        padding: 30px;
                        max-width: 80%;
                        max-height: 80%;
                        overflow: auto;
                        position: relative;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                    ">
                        <div style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #bb64b4;
                            padding-bottom: 10px;
                        ">
                            <h2 style="color: #bb64b4; margin: 0;">${title}</h2>
                            <button onclick="closePreviewModal()" style="
                                background: #bb64b4;
                                color: white;
                                border: none;
                                border-radius: 50%;
                                width: 40px;
                                height: 40px;
                                cursor: pointer;
                                font-size: 18px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                            ">×</button>
                        </div>
                        <div style="
                            font-family: 'Courier New', monospace;
                            white-space: pre-wrap;
                            line-height: 1.6;
                            color: #333;
                            max-height: 60vh;
                            overflow-y: auto;
                            padding: 20px;
                            background: #f9f9f9;
                            border-radius: 10px;
                        ">${content}</div>
                    </div>
                </div>
            `;
            
            // Add modal to page
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // Add escape key listener
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closePreviewModal();
                }
            });
        }
        
        function closePreviewModal() {
            const modal = document.getElementById('previewModal');
            if (modal) {
                modal.remove();
            }
        }
        
        // Initialize search functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add some sample functionality
            console.log('Documents page loaded successfully');
        });
    </script>
</body>
</html> 