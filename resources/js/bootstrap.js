/**
 * QMS Bootstrap JS
 * Loads Axios for HTTP requests and Bootstrap JS components.
 */

import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Bootstrap 5 JS
 */
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

import './echo';
