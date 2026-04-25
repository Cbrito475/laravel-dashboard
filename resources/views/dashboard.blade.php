<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar { min-height: 100vh; background: #212529; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-3">
                <h4 class="text-white mb-4"><i class="bi bi-speedometer2"></i> Admin</h4>
                <nav>
                    <a href="#" class="active"><i class="bi bi-house"></i> Dashboard</a>
                    <a href="#"><i class="bi bi-people"></i> Usuarios</a>
                    <a href="#"><i class="bi bi-bar-chart"></i> Métricas</a>
                    <a href="#"><i class="bi bi-gear"></i> Configuración</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4">Dashboard</h2>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card bg-primary text-white p-3">
                            <h6>Total Usuarios</h6>
                            <h2>{{ $stats['users'] }}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-success text-white p-3">
                            <h6>Activos</h6>
                            <h2>{{ $stats['active'] }}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-warning text-white p-3">
                            <h6>Pedidos</h6>
                            <h2>{{ $stats['orders'] }}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-danger text-white p-3">
                            <h6>Ingresos</h6>
                            <h2>${{ number_format($stats['revenue'], 0) }}</h2>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-3">
                            <h5>Ventas Mensuales</h5>
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-3">
                            <h5>Usuarios por Rol</h5>
                            <canvas id="rolesChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="card mt-4 p-3">
                    <h5>Últimos Usuarios</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Sales Chart
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ventas',
                    data: [12000, 19000, 15000, 25000, 22000, 30000],
                    borderColor: '#0d6efd',
                    tension: 0.4
                }]
            }
        });
        
        // Roles Chart
        new Chart(document.getElementById('rolesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Admin', 'Editor', 'Usuario'],
                datasets: [{
                    data: [2, 5, 50],
                    backgroundColor: ['#dc3545', '#ffc107', '#0d6efd']
                }]
            }
        });
    </script>
</body>
</html>