<?php
$current = $_SERVER['REQUEST_URI'];
?>
<nav class="sidebar-ocp p-3" id="sidebar">
    <style>
        .sidebar-ocp {
            transition: width 0.3s ease;
            overflow: hidden;
        }
        
        .sidebar-ocp.collapsed {
            width: 50px !important;
        }
        
        .sidebar-ocp.collapsed .nav-text,
        .sidebar-ocp.collapsed .subtitle,
        .sidebar-ocp.collapsed .nav-title,
        .sidebar-ocp.collapsed .sidebar-footer .small {
            display: none;
        }
        
        .sidebar-ocp.collapsed .logo {
            justify-content: center;
        }
        
        .main-content-ocp {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }
        
        .main-content-ocp.expanded {
            margin-left: 50px;
        }
        
        .toggle-btn {
            position: absolute;
            top: 10px;
            right: -5px;
            background: #ffffff;
            border: none;
            color: #3a7636;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 1001;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .toggle-btn i {
            font-size: 16px;
            color: #dee6deff;
        }

        .toggle-btn:hover {
            background: #f8f9fa;
            transform: scale(1.05);
        }
    </style>
    
    <button class="toggle-btn" onclick="toggleSidebar()">
        <i class="bi bi-chevron-left" id="toggleIcon"></i>
    </button>
    
    <div class="logo">
        <i class="bi bi-buildings"></i>
        <span class="nav-text">OCP</span>
    </div>
    <div class="subtitle nav-text">Maintenance</div>
    <hr>
    <div class="nav-title nav-text">Navigation</div>
    <ul class="nav flex-column mb-2">
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/dashboard" class="nav-link<?php if (strpos($current, '/dashboard') !== false)
                echo ' active'; ?>">
                <i class="bi bi-speedometer2"></i> 
                <span class="nav-text">Tableau de bord</span>
            </a>
        </li>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <li class="nav-item">
                <a href="/Gestion-des-flexibles/public/ajouter-flexible" class="nav-link<?php if (strpos($current, '/ajouter-flexible') !== false)
                    echo ' active'; ?>">
                    <i class="bi bi-plus-circle"></i> 
                    <span class="nav-text">Ajouter flexible</span>
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/stock-flexibles" class="nav-link<?php if (strpos($current, '/stock-flexibles') !== false)
                echo ' active'; ?>">
                <i class="bi bi-box-seam"></i> 
                <span class="nav-text">Stock flexibles</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/statistiques" class="nav-link<?php if (strpos($current, '/statistiques') !== false)
                echo ' active'; ?>">
                <i class="bi bi-graph-up"></i> 
                <span class="nav-text">Statistiques</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/historique-pannes" class="nav-link<?php if (strpos($current, '/historique-pannes') !== false)
                echo ' active'; ?>">
                <i class="bi bi-clock-history"></i> 
                <span class="nav-text">Historique des pannes</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/historique-flexibles" class="nav-link<?php if (strpos($current, '/historique-flexibles') !== false)
                echo ' active'; ?>">
                <i class="bi bi-cart-plus"></i> 
                <span class="nav-text">Historique des flexibles</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/catalogue" class="nav-link<?php if (strpos($current, '/catalogue') !== false)
                echo ' active'; ?>">
                <i class="bi bi-book"></i> 
                <span class="nav-text">Catalogue</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/Gestion-des-flexibles/public/parametres" class="nav-link<?php if (strpos($current, '/parametres') !== false)
                echo ' active'; ?>">
                <i class="bi bi-gear"></i> 
                <span class="nav-text">Paramètres</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer mt-auto">
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <div class="small">Admin: <?= isset($_SESSION['user_nom']) ? htmlspecialchars($_SESSION['user_nom']) . ' ' . htmlspecialchars($_SESSION['user_prenom']) : 'Non connecté' ?></div>
        <?php else: ?>
            <div class="small">Utilisateur: <?= isset($_SESSION['user_nom']) ? htmlspecialchars($_SESSION['user_nom']) . ' ' . htmlspecialchars($_SESSION['user_prenom']) : 'Non connecté' ?></div>
        <?php endif; ?>
        <a href="/Gestion-des-flexibles/public/logout" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
</nav>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content-ocp');
    const icon = document.getElementById('toggleIcon');
    
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('expanded');
    
    if (sidebar.classList.contains('collapsed')) {
        icon.className = 'bi bi-chevron-right';
    } else {
        icon.className = 'bi bi-chevron-left';
    }
}
</script>
