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

import Base from "@modular-forms/js/apps/Base.js";

import {reactive, ref, watch} from "vue";

import uploadFile from "@modular-forms/js/inputs/upload.vue";
import runImport from "./importRunner.js";
import progressBar from "@imet-core/js/templates/progress_bar.vue";


export default class ProtectedPlanetUploadApp extends Base {

    constructor(input_data) {

        const options = {
            name: 'ProtectedPlanetUploadApp',

            props: {
                records: Object,
                save_url: {
                    type: String,
                    default: null
                },
                interrupted: Boolean,
            },

            setup(props, context) {

                let records = reactive(props.records)
                let uploaded = ref(props.interrupted);
                let storeStarted = ref(false);
                let storeCompleted = ref(false);
                let storeProgress = ref(0);

                const Payload = window.ModularForms.Helpers.Payload;

                watch(records, () => {
                    toggleUploaded();
                });

                function toggleUploaded(){
                    uploaded.value = records['dataset_upload']['temp_filename'] !== null;
                }

                function storeDataset(){
                    run({records: Payload.encode(records)});
                }

                function run(startPayload){
                    storeStarted.value = true;

                    runImport(props.save_url, startPayload, updateProgress)
                        .catch(function (error) {
                            console.error(error);
                            storeStarted.value = false;  // show the button again (if there is a file to import)
                            toggleUploaded();
                        });
                }

                function updateProgress(progress){
                    storeProgress.value = progress;
                    storeCompleted.value = progress === 100;
                }

                // e.g. the page was reloaded after a PHP restart
                if(props.interrupted){
                    run(null);
                }

                return {
                    records,
                    uploaded,
                    storeDataset,
                    storeStarted,
                    storeProgress,
                    storeCompleted
                }

            }

        }

        return super(options, input_data)
            .component('upload', uploadFile)
            .component('progressBar', progressBar);
    }
}
