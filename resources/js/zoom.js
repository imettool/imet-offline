/*
 * Copyright (C) 2025 European Union
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by the Free Software Foundation,
 * either version 3 of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * Zoom the whole webview through NativePHP, instead of restyling the page (modular-forms default)
 */
const zoom = (action) => fetch('/zoom/' + action, {
    method: 'post',
    headers: {
        "X-CSRF-Token": window.Laravel.csrfToken,
    },
}).catch(error => console.error('Zoom failed:', error));

// Not window.Native: it is missing in windows opened by links with target="_blank"
if (navigator.userAgent.includes('Electron/')) {

    // Used by the zoom buttons in the sidebar
    Object.assign(window.ModularForms.Helpers.Animation, {
        zoomIn: () => zoom('in'),
        zoomOut: () => zoom('out'),
        zoomReset: () => zoom('reset'),
    });

    // NativePHP resets the zoom on each page load
    document.addEventListener('DOMContentLoaded', () => zoom('apply'));

}
