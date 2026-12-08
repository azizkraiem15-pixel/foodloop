<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
    <div class="sidebar-brand-icon"><i class="fas fa-fw fa-leaf"></i></div>
    <div class="sidebar-brand-text mx-3">FoodLoop</div>
  </a>
  <hr class="sidebar-divider my-0">
  <li class="nav-item <?= $page === 'dashboard' ? 'active' : '' ?>">
    <a class="nav-link" href="dashboard.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Tableau de bord</span></a>
  </li>
  <hr class="sidebar-divider">
  <div class="sidebar-heading">Gestion</div>
  <li class="nav-item <?= $page === 'restaurants' ? 'active' : '' ?>">
    <a class="nav-link" href="restaurants.php"><i class="fas fa-fw fa-utensils"></i><span>Restaurants</span></a>
  </li>
  <li class="nav-item <?= $page === 'dons' ? 'active' : '' ?>">
    <a class="nav-link" href="dons.php"><i class="fas fa-fw fa-gift"></i><span>Dons</span></a>
  </li>
  <li class="nav-item <?= $page === 'associations' ? 'active' : '' ?>">
    <a class="nav-link" href="associations.php"><i class="fas fa-fw fa-hands-helping"></i><span>Associations</span></a>
  </li>
  <hr class="sidebar-divider">
  <li class="nav-item">
    <a class="nav-link" href="../FrontOffice/index.php"><i class="fas fa-fw fa-globe"></i><span>Voir le site</span></a>
  </li>
  <hr class="sidebar-divider d-none d-md-block">
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Réduire le menu"></button>
  </div>
</ul>
