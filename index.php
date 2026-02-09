<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📁 Autoindex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; font-size: 0.9rem; }
        .file-icon { width: 20px; text-align: center; margin-right: 8px; font-size: 1.1rem; }
        .list-group-item:hover { background-color: var(--bs-tertiary-bg); }
        .theme-switch { cursor: pointer; }
        .list-group-item { padding: 0.5rem 1rem; }
    </style>
</head>
<body class="bg-body-tertiary">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-muted mb-0">Directorio: <?php echo basename(getcwd()); ?></h6>
                <div class="form-check form-switch theme-switch">
                    <input class="form-check-input" type="checkbox" id="themeSelector">
                    <label class="form-check-label" for="themeSelector">🌙</label>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-2">
                    <h5 class="mb-0 text-center">📂 Explorador</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php
                        $dir = ".";
                        $files = scandir($dir);
                        
                        // Separar carpetas y archivos
                        $folders = [];
                        $otherFiles = [];

                        foreach ($files as $file) {
                            if ($file === "." || $file === ".." || $file === "index.php") continue;
                            
                            if (is_dir($file)) {
                                $folders[] = $file;
                            } else {
                                $otherFiles[] = $file;
                            }
                        }

                        // Mostrar carpetas primero
                        foreach ($folders as $folder) {
                            echo '<a href="' . $folder . '" class="list-group-item list-group-item-action py-3 d-flex align-items-center">
                                    <span class="file-icon">📁</span>
                                    <span>' . $folder . '</span>
                                  </a>';
                        }

                        // Mostrar archivos
                        foreach ($otherFiles as $file) {
                            echo '<a href="' . $file . '" class="list-group-item list-group-item-action py-3 d-flex align-items-center">
                                    <span class="file-icon">📄</span>
                                    <span>' . $file . '</span>
                                  </a>';
                        }

                        if (empty($folders) && empty($otherFiles)) {
                            echo '<div class="p-4 text-center text-muted">La carpeta está vacía.</div>';
                        }
                        ?>
                    </div>
                </div>
                <div class="card-footer bg-body-tertiary text-end py-2">
                    <small class="text-muted">Generado automáticamente</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const themeSelector = document.getElementById('themeSelector');
    const htmlElement = document.documentElement;

    // Cargar preferencia guardada
    const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    htmlElement.setAttribute('data-bs-theme', savedTheme);
    themeSelector.checked = savedTheme === 'dark';

    themeSelector.addEventListener('change', () => {
        const theme = themeSelector.checked ? 'dark' : 'light';
        htmlElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('theme', theme);
    });
</script>
</body>
</html>