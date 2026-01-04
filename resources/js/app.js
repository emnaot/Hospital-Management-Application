import './bootstrap';

// Import de Vue 3
import { createApp } from 'vue';

// Import des composants Vue
import PatientList from './components/PatientList.vue';
import PatientForm from './components/PatientForm.vue';

// Création de l'application Vue
const app = createApp({});

// Enregistrement des composants globalement
app.component('patient-list', PatientList);
app.component('patient-form', PatientForm);

// Montage de l'application Vue sur l'élément #app
app.mount('#app');
