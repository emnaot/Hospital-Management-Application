<template>
  <div class="min-h-screen bg-light-bg py-8">
    <div class="container mx-auto px-6 max-w-4xl">
      <!-- Header -->
      <div class="mb-6">
        <a href="/patients/liste" class="inline-flex items-center gap-2 text-primary-500 hover:text-primary-600 transition-colors mb-4 font-medium">
          <span>←</span>
          <span>Retour à la liste</span>
        </a>
        
        <div class="bg-light-card border border-light-border rounded-xl p-6">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center text-2xl">
              {{ isEditMode ? '✏️' : '➕' }}
            </div>
            <div>
              <h1 class="text-2xl font-bold text-text-primary">
                {{ isEditMode ? 'Modifier Patient' : 'Nouveau Patient' }}
              </h1>
              <p class="text-text-muted text-sm">
                {{ isEditMode ? 'Mise à jour du dossier' : 'Création d\'un nouveau dossier' }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Message d'erreur -->
      <div v-if="error" class="bg-red/10 border border-red text-text-primary px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <span>⚠️</span>
        <span>{{ error }}</span>
      </div>

      <!-- Formulaire -->
      <form @submit.prevent="submitForm" class="bg-light-1 border border-light-border rounded-xl p-6 shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          
          <!-- Numéro de sécurité sociale -->
          <div class="md:col-span-2">
            <label class="block text-text-primary text-sm font-semibold mb-2" for="num_securite_sociale">
              Numéro de Sécurité Sociale <span class="text-red">*</span>
            </label>
            <input
              v-model="form.num_securite_sociale"
              type="text"
              id="num_securite_sociale"
              maxlength="15"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all font-mono"
              :class="{ 'border-red ring-2 ring-red/20': errors.num_securite_sociale }"
              placeholder="123456789012345"
            />
            <p v-if="errors.num_securite_sociale" class="text-red text-xs mt-1">
              {{ errors.num_securite_sociale[0] }}
            </p>
          </div>

          <!-- Nom -->
          <div>
            <label class="block text-text-primary text-sm font-semibold mb-2" for="nom">
              Nom <span class="text-red">*</span>
            </label>
            <input
              v-model="form.nom"
              type="text"
              id="nom"
              maxlength="100"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all"
              :class="{ 'border-red ring-2 ring-red/20': errors.nom }"
              placeholder="Nom du patient"
            />
            <p v-if="errors.nom" class="text-red text-xs mt-1">
              {{ errors.nom[0] }}
            </p>
          </div>

          <!-- Prénom -->
          <div>
            <label class="block text-text-primary text-sm font-semibold mb-2" for="prenom">
              Prénom <span class="text-red">*</span>
            </label>
            <input
              v-model="form.prenom"
              type="text"
              id="prenom"
              maxlength="100"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all"
              :class="{ 'border-red ring-2 ring-red/20': errors.prenom }"
              placeholder="Prénom du patient"
            />
            <p v-if="errors.prenom" class="text-red text-xs mt-1">
              {{ errors.prenom[0] }}
            </p>
          </div>

          <!-- Date de naissance -->
          <div>
            <label class="block text-text-primary text-sm font-semibold mb-2" for="date_naiss">
              Date de Naissance <span class="text-red">*</span>
            </label>
            <input
              v-model="form.date_naiss"
              type="date"
              id="date_naiss"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all"
              :class="{ 'border-red ring-2 ring-red/20': errors.date_naiss }"
            />
            <p v-if="errors.date_naiss" class="text-red text-xs mt-1">
              {{ errors.date_naiss[0] }}
            </p>
          </div>

          <!-- État civil -->
          <div>
            <label class="block text-text-primary text-sm font-semibold mb-2" for="etat_civile">
              État Civil <span class="text-red">*</span>
            </label>
            <select
              v-model="form.etat_civile"
              id="etat_civile"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all cursor-pointer"
              :class="{ 'border-red ring-2 ring-red/20': errors.etat_civile }"
            >
              <option value="">Sélectionner</option>
              <option value="Célibataire">Célibataire</option>
              <option value="Marié(e)">Marié(e)</option>
              <option value="Divorcé(e)">Divorcé(e)</option>
              <option value="Veuf(ve)">Veuf(ve)</option>
              <option value="Pacsé(e)">Pacsé(e)</option>
            </select>
            <p v-if="errors.etat_civile" class="text-red text-xs mt-1">
              {{ errors.etat_civile[0] }}
            </p>
          </div>

          <!-- Caisse -->
          <div class="md:col-span-2">
            <label class="block text-text-primary text-sm font-semibold mb-2" for="caisse">
              Caisse d'Assurance Maladie <span class="text-red">*</span>
            </label>
            <select
              v-model="form.caisse"
              id="caisse"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all cursor-pointer"
              :class="{ 'border-red ring-2 ring-red/20': errors.caisse }"
            >
              <option value="">Sélectionner une caisse</option>
              <option value="CPAM - Caisse Primaire d'Assurance Maladie">CPAM - Caisse Primaire d'Assurance Maladie</option>
              <option value="MSA - Mutualité Sociale Agricole">MSA - Mutualité Sociale Agricole</option>
              <option value="RSI - Régime Social des Indépendants">RSI - Régime Social des Indépendants</option>
              <option value="MGEN - Mutuelle Générale de l'Éducation Nationale">MGEN - Mutuelle Générale de l'Éducation Nationale</option>
              <option value="MAIF - Mutuelle Assurance Instituteur France">MAIF - Mutuelle Assurance Instituteur France</option>
            </select>
            <p v-if="errors.caisse" class="text-red text-xs mt-1">
              {{ errors.caisse[0] }}
            </p>
          </div>

          <!-- Téléphone -->
          <div>
            <label class="block text-text-primary text-sm font-semibold mb-2" for="tel">
              Téléphone <span class="text-red">*</span>
            </label>
            <input
              v-model="form.tel"
              type="tel"
              id="tel"
              maxlength="20"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all"
              :class="{ 'border-red ring-2 ring-red/20': errors.tel }"
              placeholder="06 12 34 56 78"
            />
            <p v-if="errors.tel" class="text-red text-xs mt-1">
              {{ errors.tel[0] }}
            </p>
          </div>

          <!-- Adresse -->
          <div class="md:col-span-2">
            <label class="block text-text-primary text-sm font-semibold mb-2" for="adresse">
              Adresse <span class="text-red">*</span>
            </label>
            <textarea
              v-model="form.adresse"
              id="adresse"
              rows="3"
              class="w-full px-4 py-2.5 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all resize-none"
              :class="{ 'border-red ring-2 ring-red/20': errors.adresse }"
              placeholder="Adresse complète du patient"
            ></textarea>
            <p v-if="errors.adresse" class="text-red text-xs mt-1">
              {{ errors.adresse[0] }}
            </p>
          </div>
        </div>

        <!-- Boutons -->
        <div class="flex items-center justify-between mt-6 pt-5 border-t border-light-border">
          <a 
            href="/patients/liste"
            class="px-6 py-2.5 bg-light-card hover:bg-light-hover border border-light-border text-text-primary font-semibold rounded-lg transition-all"
          >
            Annuler
          </a>
          
          <button
            type="submit"
            :disabled="submitting"
            class="px-6 py-2.5 bg-primary-600 hover:bg-primary-500 text-light-1 font-semibold rounded-lg transition-all disabled:opacity-50 shadow-lg flex items-center gap-2"
          >
            <div v-if="submitting" class="w-4 h-4 border-2 border-light-1 border-t-transparent rounded-full animate-spin"></div>
            <span>{{ submitting ? 'Enregistrement...' : (isEditMode ? 'Mettre à jour' : 'Enregistrer') }}</span>
          </button>
        </div>

        <div class="mt-4 text-center">
          <p class="text-text-muted text-xs">
            <span class="text-red">*</span> Champs obligatoires
          </p>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PatientForm',
  
  props: {
    patientId: {
      type: [String, Number],
      default: null,
    },
  },

  data() {
    return {
      form: {
        num_securite_sociale: '',
        caisse: '',
        nom: '',
        prenom: '',
        etat_civile: '',
        date_naiss: '',
        adresse: '',
        tel: '',
      },
      errors: {},
      error: null,
      submitting: false,
    };
  },

  computed: {
    isEditMode() {
      return this.patientId !== null && this.patientId !== undefined;
    },
  },

  mounted() {
    if (this.isEditMode) {
      this.loadPatient();
    }
  },

  methods: {
    async loadPatient() {
      try {
        const response = await axios.get(`/api/patients/${this.patientId}`);
        
        if (response.data.success) {
          const patient = response.data.data;
          this.form = {
            num_securite_sociale: patient.num_securite_sociale,
            caisse: patient.caisse,
            nom: patient.nom,
            prenom: patient.prenom,
            etat_civile: patient.etat_civile,
            date_naiss: patient.date_naiss,
            adresse: patient.adresse,
            tel: patient.tel,
          };
        }
      } catch (err) {
        console.error('Erreur:', err);
        this.error = 'Impossible de charger les données';
      }
    },

    async submitForm() {
      this.errors = {};
      this.error = null;
      this.submitting = true;

      try {
        let response;
        
        if (this.isEditMode) {
          response = await axios.put(`/api/patients/${this.patientId}`, this.form);
        } else {
          response = await axios.post('/api/patients', this.form);
        }

        if (response.data.success) {
          const message = this.isEditMode ? 'Patient modifié avec succès' : 'Patient créé avec succès';
          window.location.href = `/patients/liste?message=${encodeURIComponent(message)}`;
        }
      } catch (err) {
        console.error('Erreur:', err);
        
        if (err.response && err.response.status === 422) {
          this.errors = err.response.data.errors || {};
          this.error = 'Veuillez corriger les erreurs';
        } else {
          this.error = 'Erreur lors de l\'enregistrement';
        }
      } finally {
        this.submitting = false;
      }
    },
  },
};
</script>

<style scoped>
select {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%23877EFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");
  background-position: right 1rem center;
  background-repeat: no-repeat;
  background-size: 1.25em 1.25em;
  padding-right: 2.5rem;
  appearance: none;
}
</style>
