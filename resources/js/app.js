import './bootstrap';
import { createApp } from 'vue';
import { createVuetify } from 'vuetify';
import * as components from 'vuetify/components';
import * as directives from 'vuetify/directives';
import 'vuetify/styles';

import Dashboard from './components/Dashboard.vue';

const vuetify = createVuetify({
  components,
  directives,
});

const app = createApp({});
app.use(vuetify);
app.component('dashboard', Dashboard);
app.mount('#app');
