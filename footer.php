    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Ivor Paine Memorial Hospital. Designed for Clinical Excellence.</p>
        <p style="margin-top: 0.5rem; opacity: 0.6;">System Status: <span style="color: #388e3c;"><i class="fa-solid fa-circle"></i> Online</span></p>
    </footer>

    </div> <!-- End Main Wrapper -->

    <!-- Toast Notification Container -->
    <div id="toast-container"></div>

    <script>
    /* ═══════════════════════════════════════════════════
       showToast(message, type) — Lightweight Vanilla JS
       Toast Notification System
       Types: 'success' | 'error' | 'info'
       ═══════════════════════════════════════════════════ */
    function showToast(message, type) {
        type = type || 'info';

        var container = document.getElementById('toast-container');
        if (!container) return;

        // Icon map
        var icons = {
            success: 'fa-solid fa-circle-check',
            error:   'fa-solid fa-circle-xmark',
            info:    'fa-solid fa-circle-info'
        };

        // Build the pill
        var pill = document.createElement('div');
        pill.className = 'toast-pill toast-' + type;
        pill.innerHTML =
            '<i class="toast-icon ' + (icons[type] || icons.info) + '"></i>' +
            '<span>' + message + '</span>' +
            '<button class="toast-close" aria-label="Close">&times;</button>' +
            '<div class="toast-progress"></div>';

        container.appendChild(pill);

        // Close button handler
        pill.querySelector('.toast-close').addEventListener('click', function () {
            dismissToast(pill);
        });

        // Auto-dismiss after 3s
        setTimeout(function () {
            dismissToast(pill);
        }, 3000);
    }

    function dismissToast(pill) {
        if (pill.classList.contains('toast-exit')) return;
        pill.classList.add('toast-exit');
        pill.addEventListener('animationend', function () {
            pill.remove();
        });
    }

    /* ── Auto-convert existing PHP alert divs to Toasts ── */
    document.addEventListener('DOMContentLoaded', function () {
        // Convert .alert-success divs
        document.querySelectorAll('.alert.alert-success').forEach(function (el) {
            showToast(el.textContent.trim(), 'success');
            el.style.display = 'none';
        });

        // Convert .alert-error divs
        document.querySelectorAll('.alert.alert-error').forEach(function (el) {
            showToast(el.textContent.trim(), 'error');
            el.style.display = 'none';
        });

        /* ── Theme Toggle Logic ── */
        var themeToggle = document.getElementById('themeToggle');
        var themeIcon = themeToggle ? themeToggle.querySelector('i') : null;
        var themeText = document.getElementById('themeToggleText');
        
        function updateThemeUI(theme) {
            if (!themeIcon || !themeText) return;
            if (theme === 'dark') {
                themeIcon.className = 'fa-solid fa-sun';
                themeText.textContent = 'Light Mode';
            } else {
                themeIcon.className = 'fa-solid fa-moon';
                themeText.textContent = 'Dark Mode';
            }
        }
        
        var currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        updateThemeUI(currentTheme);

        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                var newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeUI(newTheme);
            });
        }
        
        /* ── Client-Side Table Searching & Sorting ── */
        // Searching
        var searchInput = document.getElementById('tableSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                var filter = searchInput.value.toLowerCase();
                var tbody = document.querySelector('.table-container tbody');
                if (tbody) {
                    var rows = tbody.getElementsByTagName('tr');
                    for (var i = 0; i < rows.length; i++) {
                        var rowText = rows[i].textContent.toLowerCase();
                        rows[i].style.display = rowText.includes(filter) ? '' : 'none';
                    }
                }
            });
        }
        
        // Sorting
        var headers = document.querySelectorAll('.table-container th.sortable');
        headers.forEach(function(header, index) {
            header.style.cursor = 'pointer';
            header.setAttribute('data-tooltip', 'Click to sort');
            header.addEventListener('click', function() {
                var table = header.closest('table');
                var tbody = table.querySelector('tbody');
                var rows = Array.from(tbody.querySelectorAll('tr'));
                var isAscending = header.classList.contains('sort-asc');
                
                // Clear other sorts
                headers.forEach(h => { h.classList.remove('sort-asc', 'sort-desc'); });
                
                rows.sort(function(rowA, rowB) {
                    var cellA = rowA.children[index].textContent.trim();
                    var cellB = rowB.children[index].textContent.trim();
                    
                    if (!isNaN(cellA) && !isNaN(cellB) && cellA !== '' && cellB !== '') {
                        return isAscending ? cellB - cellA : cellA - cellB;
                    }
                    
                    return isAscending 
                        ? cellB.localeCompare(cellA, undefined, {numeric: true, sensitivity: 'base'}) 
                        : cellA.localeCompare(cellB, undefined, {numeric: true, sensitivity: 'base'});
                });
                
                header.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
                
                rows.forEach(function(row) {
                    tbody.appendChild(row); // Reorder
                });
            });
        });
    });
    </script>

</body>
</html>

