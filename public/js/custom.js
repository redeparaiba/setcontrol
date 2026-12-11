/**
 * URL da linha: data-url (preferencial) ou data-href.
 * @param {HTMLTableRowElement} row
 * @returns {string|null}
 */
function getRowNavigationUrl(row) {
    return row.getAttribute('data-url') || row.getAttribute('data-href');
}

/**
 * Ignora clique quando o alvo é controle ou está dentro do menu dropdown.
 * @param {EventTarget} target
 * @returns {boolean}
 */
function isTableRowNavSuppressedClick(target) {
    if (!target || !target.closest) {
        return false;
    }
    return Boolean(target.closest(
        'a, button, input, select, textarea, label, .dropdown-menu'
    ));
}

/**
 * Liga cliques e teclado (Enter/Espaço) em linhas com data-url ou data-href dentro de table.table-rows-navigate.
 * @param {ParentNode} [root=document]
 */
function initTableRowNavigation(root) {
    var scope = root || document;
    scope.querySelectorAll('table.table-rows-navigate tbody tr').forEach(function (row) {
        if (!getRowNavigationUrl(row)) {
            return;
        }
        bindTableRowNav(row);
    });
}

function bindTableRowNav(row) {
    if (row.dataset.scRowNavBound === '1') {
        return;
    }
    row.dataset.scRowNavBound = '1';

    if (!row.hasAttribute('tabindex')) {
        row.setAttribute('tabindex', '0');
    }

    row.addEventListener('click', function (e) {
        if (isTableRowNavSuppressedClick(e.target)) {
            return;
        }
        var url = getRowNavigationUrl(row);
        if (!url) {
            return;
        }
        if (e.ctrlKey || e.metaKey) {
            window.open(url, '_blank');
            return;
        }
        window.location.href = url;
    });

    row.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') {
            return;
        }
        e.preventDefault();
        var url = getRowNavigationUrl(row);
        if (url) {
            window.location.href = url;
        }
    });
}

window.SetCon = window.SetCon || {};
window.SetCon.initTableRowNavigation = initTableRowNavigation;

/**
 * AdminLTE inicializa OverlayScrollbars no window.load com overflow-x: scroll.
 * Isso exibe barra horizontal ao hover (transform/ícones). Força eixo X oculto.
 */
function patchAdminSidebarOverlayScrollbars() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.overlayScrollbars !== 'function') {
        return;
    }
    var $sidebar = jQuery('.main-sidebar .sidebar');
    if (!$sidebar.length) {
        return;
    }
    $sidebar.overlayScrollbars({
        overflowBehavior: {
            x: 'hidden',
            y: 'scroll',
        },
    });
}

window.addEventListener('load', function () {
    patchAdminSidebarOverlayScrollbars();
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            var icon = this.querySelector('span');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    initTableRowNavigation();
});
