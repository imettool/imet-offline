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

import {reactive, ref, watch, toRaw} from "vue";

import runImport from "./importRunner.js";
import progressBar from "@imet-core/js/templates/progress_bar.vue";


export default class SpeciesSetupApp extends Base {

    constructor(input_data) {

        const options = {
            name: 'SpeciesSetupApp',

            props: {
                save_url: String,
                progress: Number,
            },

            setup(props, context) {

                // Not null if the import has already been started: e.g. the page was reloaded after a PHP restart
                let taskStarted = ref(props.progress !== null);
                let taskCompleted = ref(props.progress === 100);
                let taskProgress = ref(props.progress ?? 0);

                function storeDataset(){
                    run({});
                }

                function run(startPayload){
                    taskStarted.value = true;

                    runImport(props.save_url, startPayload, updateProgress)
                        .catch(function (error) {
                            console.error(error);
                            taskStarted.value = false;  // show the button again: it continues the import
                        });
                }

                function updateProgress(progress){
                    taskProgress.value = progress;
                    taskCompleted.value = progress === 100;
                }

                if(taskStarted.value && !taskCompleted.value){
                    run(null);
                }

                return {
                    storeDataset,
                    taskStarted,
                    taskProgress,
                    taskCompleted
                }

            }

        }

        return super(options, input_data)
            .component('progressBar', progressBar);
    }
}
