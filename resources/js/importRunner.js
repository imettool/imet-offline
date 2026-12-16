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

const RETRY_DELAY = 2000;
const MAX_SERVER_ERRORS = 3;

/**
 * Run an import step by step until it is completed (see App\Helpers\ResumableImport).
 * While PHP is restarting the steps cannot reach it: keep trying, the import continues from where it was.
 *
 * @param {string} url
 * @param {Object|null} startPayload sent until the import is started, null to continue an interrupted import
 * @param {function(number)} onProgress
 * @returns {Promise<void>} rejected if the server keeps answering with an error
 */
export default async function runImport(url, startPayload, onProgress) {
    let progress = 0;
    let serverErrors = 0;

    while (progress < 100) {
        let response = null;

        try {
            response = await fetch(url, {
                method: 'POST',
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-Token": window.Laravel.csrfToken,
                },
                body: JSON.stringify({_method: 'PATCH', start: startPayload !== null, ...startPayload}),
            });

            if (response.ok) {
                progress = (await response.json()).progress;
                startPayload = null;
                serverErrors = 0;
                onProgress(progress);
                continue;
            }
        } catch (error) {
            // PHP not reachable, or killed while answering
            console.warn(error);
            response = null;
        }

        if (response !== null && ++serverErrors >= MAX_SERVER_ERRORS) {
            throw new Error(`Import failed: HTTP ${response.status}`);
        }

        await new Promise((resolve) => setTimeout(resolve, RETRY_DELAY));
    }
}
