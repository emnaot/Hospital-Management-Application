<template>
  <div class="min-h-screen bg-light-bg">
    <div class="container mx-auto px-6 py-8">
      <!-- Header -->
      <div class="flex justify-between items-center mb-8">
        <div>
          <h1 class="text-3xl font-bold text-text-primary mb-2">Patients</h1>
          <p class="text-text-muted text-sm">{{ totalPatients }} patient(s) enregistré(s)</p>
        </div>
        
        <a 
          href="/patients/create"
          class="px-6 py-3 bg-primary-600 hover:bg-primary-500 text-light-1 font-semibold rounded-lg transition-all duration-300 shadow-lg flex items-center gap-2"
        >
          <span>+</span>
          <span>Nouveau</span>
        </a>
      </div>

      <!-- Messages -->
      <div v-if="loading" class="flex items-center justify-center py-16">
        <div class="w-12 h-12 border-4 border-primary-500 border-t-transparent rounded-full animate-spin"></div>
        <p class="ml-3 text-text-muted">Chargement...</p>
      </div>

      <div v-if="error" class="bg-red/10 border border-red text-text-primary px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <span>⚠️</span>
        <span>{{ error }}</span>
      </div>

      <div v-if="successMessage" class="bg-success/10 border border-success text-text-primary px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <span>✅</span>
        <span>{{ successMessage }}</span>
      </div>

      <!-- Stats -->
      <div v-if="!loading && patients.length > 0" class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-light-card border border-light-border rounded-lg p-4 hover:shadow-md transition-all">
          <p class="text-text-muted text-xs mb-1">Total Patients</p>
          <p class="text-2xl font-bold text-text-primary">{{ totalPatients }}</p>
        </div>
        
        <div class="bg-light-card border border-light-border rounded-lg p-4 hover:shadow-md transition-all">
          <p class="text-text-muted text-xs mb-1">Sur cette page</p>
          <p class="text-2xl font-bold text-primary-500">{{ paginatedPatients.length }}</p>
        </div>

        <div class="bg-light-card border border-light-border rounded-lg p-4 hover:shadow-md transition-all">
          <p class="text-text-muted text-xs mb-1">Résultats filtrés</p>
          <p class="text-2xl font-bold text-secondary-500">{{ filteredPatients.length }}</p>
        </div>

        <div class="bg-light-card border border-light-border rounded-lg p-4 hover:shadow-md transition-all">
          <p class="text-text-muted text-xs mb-1">Page actuelle</p>
          <p class="text-2xl font-bold text-secondary-500">{{ currentPage }}/{{ totalPages }}</p>
        </div>
      </div>

      <!-- Recherche et filtres -->
      <div v-if="!loading && patients.length > 0" class="bg-light-card border border-light-border rounded-lg p-4 mb-6 flex flex-col md:flex-row gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="🔍 Rechercher un patient..."
          class="flex-1 px-4 py-2 bg-light-bg border border-light-border rounded-lg text-text-primary placeholder-text-muted text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-all"
        />
        <select
          v-model="filterEtatCivil"
          class="px-4 py-2 bg-light-bg border border-light-border rounded-lg text-text-primary text-sm focus:outline-none focus:border-primary-500 cursor-pointer"
        >
          <option value="">Tous les états civils</option>
          <option value="Célibataire">Célibataire</option>
          <option value="Marié(e)">Marié(e)</option>
          <option value="Divorcé(e)">Divorcé(e)</option>
          <option value="Veuf(ve)">Veuf(ve)</option>
          <option value="Pacsé(e)">Pacsé(e)</option>
        </select>
      </div>

      <!-- Tableau -->
      <div v-if="!loading && filteredPatients.length > 0" class="bg-light-1 border border-light-border rounded-lg overflow-hidden shadow-md">
        <table class="min-w-full text-sm">
          <thead class="bg-light-card border-b border-light-border">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">ID</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">Patient</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">N° Sécurité Sociale</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">Naissance</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">Contact</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-text-secondary uppercase">Statut</th>
              <th class="px-4 py-3 text-center text-xs font-semibold text-text-secondary uppercase">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="patient in paginatedPatients" :key="patient.id" class="hover:bg-light-hover transition-colors">
              <td class="px-4 py-4">
                <span class="text-text-muted font-mono text-xs">#{{ patient.id }}</span>
              </td>
              <td class="px-4 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-lg bg-primary-600 flex items-center justify-center text-sm font-bold text-light-1">
                    {{ patient.prenom.charAt(0) }}{{ patient.nom.charAt(0) }}
                  </div>
                  <div>
                    <p class="text-text-primary font-semibold">{{ patient.prenom }} {{ patient.nom }}</p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-4 text-text-primary font-mono text-xs">{{ patient.num_securite_sociale }}</td>
              <td class="px-4 py-4 text-text-primary">{{ formatDate(patient.date_naiss) }}</td>
              <td class="px-4 py-4 text-text-primary">{{ patient.tel }}</td>
              <td class="px-4 py-4">
                <span class="px-3 py-1 bg-secondary-500/10 text-secondary-500 text-xs font-medium rounded-full border border-secondary-500/20">
                  {{ patient.etat_civile }}
                </span>
              </td>
              <td class="px-4 py-4">
                <div class="flex items-center justify-center gap-2">
                  <button 
                    @click="viewPatient(patient.id)"
                    class="p-2 bg-primary-600 hover:bg-primary-500 text-light-1 rounded-lg transition-all"
                    title="Voir"
                  >
                    <span class="text-sm">👁️</span>
                  </button>
                  
                  <a 
                    :href="`/patients/edit/${patient.id}`"
                    class="p-2 bg-secondary-500 hover:bg-secondary-600 text-light-1 rounded-lg transition-all"
                    title="Modifier"
                  >
                    <span class="text-sm">✏️</span>
                  </a>
                  
                  <button 
                    @click="confirmDelete(patient.id, patient.nom, patient.prenom)"
                    class="p-2 bg-red hover:bg-red/90 text-light-1 rounded-lg transition-all"
                    title="Supprimer"
                  >
                    <span class="text-sm">🗑️</span>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="!loading && filteredPatients.length > 0" class="mt-6 flex flex-col md:flex-row items-center justify-between gap-4 bg-light-card border border-light-border rounded-lg p-4">
        <div class="text-text-muted text-sm">
          <span class="text-text-primary font-semibold">{{ startIndex + 1 }}-{{ Math.min(endIndex, filteredPatients.length) }}</span> sur 
          <span class="text-text-primary font-semibold">{{ filteredPatients.length }}</span>
        </div>
        
        <div class="flex items-center gap-2">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-4 py-2 bg-light-bg hover:bg-light-hover border border-light-border text-text-primary rounded-lg transition-all disabled:opacity-30 disabled:cursor-not-allowed text-sm"
          >
            ←
          </button>
          
          <div class="flex items-center gap-1">
            <button
              v-for="page in visiblePages"
              :key="page"
              @click="goToPage(page)"
              :class="[
                'w-9 h-9 rounded-lg text-sm font-semibold transition-all',
                currentPage === page 
                  ? 'bg-primary-600 text-light-1' 
                  : 'bg-light-bg border border-light-border text-text-primary hover:bg-light-hover'
              ]"
            >
              {{ page }}
            </button>
          </div>
          
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="px-4 py-2 bg-light-bg hover:bg-light-hover border border-light-border text-text-primary rounded-lg transition-all disabled:opacity-30 disabled:cursor-not-allowed text-sm"
          >
            →
          </button>
        </div>
      </div>

      <!-- Aucun résultat -->
      <div v-if="!loading && filteredPatients.length === 0 && searchQuery" class="text-center py-16 bg-light-card rounded-lg border border-light-border">
        <div class="text-4xl mb-3">🔍</div>
        <h2 class="text-lg font-bold text-text-primary mb-2">Aucun résultat</h2>
        <p class="text-text-muted text-sm">Modifiez vos critères de recherche</p>
      </div>

      <!-- Aucun patient -->
      <div v-if="!loading && patients.length === 0" class="text-center py-20 bg-light-card rounded-lg border border-light-border">
        <div class="text-5xl mb-4">📋</div>
        <h2 class="text-xl font-bold text-text-primary mb-2">Aucun patient</h2>
        <p class="text-text-muted mb-6 text-sm">Commencez par ajouter votre premier patient</p>
        <a 
          href="/patients/create" 
          class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-500 text-light-1 font-semibold rounded-lg transition-all shadow-lg"
        >
          <span>+</span>
          <span>Ajouter</span>
        </a>
      </div>
    </div>

    <!-- Modal -->
    <transition
      enter-active-class="transition-all duration-300"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition-all duration-200"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div v-if="showModal" class="fixed inset-0 bg-dark-1/60 backdrop-blur-sm overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4" @click="closeModal">
        <div class="relative bg-light-1 border border-light-border w-full max-w-3xl shadow-2xl rounded-xl p-6" @click.stop">
          <div class="flex justify-between items-center mb-6 pb-4 border-b border-light-border">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-lg bg-primary-600 flex items-center justify-center text-base font-bold text-light-1">
                {{ selectedPatient?.prenom.charAt(0) }}{{ selectedPatient?.nom.charAt(0) }}
              </div>
              <div>
                <h3 class="text-xl font-bold text-text-primary">{{ selectedPatient?.prenom }} {{ selectedPatient?.nom }}</h3>
                <p class="text-text-muted text-sm">Dossier #{{ selectedPatient?.id }}</p>
              </div>
            </div>
            <button 
              @click="closeModal" 
              class="w-10 h-10 flex items-center justify-center hover:bg-light-hover text-text-secondary hover:text-text-primary rounded-lg transition-all"
            >
              <span class="text-2xl">&times;</span>
            </button>
          </div>
          
          <div v-if="selectedPatient" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div class="bg-light-card border border-light-border rounded-lg p-4">
                <p class="text-text-muted text-xs mb-1">N° Sécurité Sociale</p>
                <p class="text-text-primary font-mono text-sm">{{ selectedPatient.num_securite_sociale }}</p>
              </div>

              <div class="bg-light-card border border-light-border rounded-lg p-4">
                <p class="text-text-muted text-xs mb-1">Date de Naissance</p>
                <p class="text-text-primary">{{ formatDate(selectedPatient.date_naiss) }}</p>
              </div>

              <div class="bg-light-card border border-light-border rounded-lg p-4">
                <p class="text-text-muted text-xs mb-1">État Civil</p>
                <span class="inline-block px-3 py-1 bg-secondary-500/10 text-secondary-500 text-xs font-medium rounded-full border border-secondary-500/20">
                  {{ selectedPatient.etat_civile }}
                </span>
              </div>

              <div class="bg-light-card border border-light-border rounded-lg p-4">
                <p class="text-text-muted text-xs mb-1">Téléphone</p>
                <p class="text-text-primary">{{ selectedPatient.tel }}</p>
              </div>

              <div class="bg-light-card border border-light-border rounded-lg p-4 col-span-2">
                <p class="text-text-muted text-xs mb-1">Caisse d'Assurance</p>
                <p class="text-text-primary text-sm">{{ selectedPatient.caisse }}</p>
              </div>

              <div class="bg-light-card border border-light-border rounded-lg p-4 col-span-2">
                <p class="text-text-muted text-xs mb-1">Adresse</p>
                <p class="text-text-primary text-sm">{{ selectedPatient.adresse }}</p>
              </div>
            </div>
          </div>
          
          <div class="mt-6 pt-4 border-t border-light-border flex justify-end gap-3">
            <button 
              @click="closeModal"
              class="px-5 py-2 bg-light-card hover:bg-light-hover border border-light-border text-text-primary font-semibold rounded-lg transition-all"
            >
              Fermer
            </button>
            <a
              :href="`/patients/edit/${selectedPatient?.id}`"
              class="px-5 py-2 bg-primary-600 hover:bg-primary-500 text-light-1 font-semibold rounded-lg transition-all"
            >
              Modifier
            </a>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
export default {
  name: 'PatientList',
  
  data() {
    return {
      patients: [],
      loading: true,
      error: null,
      successMessage: null,
      showModal: false,
      selectedPatient: null,
      currentPage: 1,
      perPage: 5,
      searchQuery: '',
      filterEtatCivil: '',
    };
  },

  computed: {
    totalPatients() {
      return this.patients.length;
    },

    filteredPatients() {
      let filtered = this.patients;
      
      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase();
        filtered = filtered.filter(p => 
          p.nom.toLowerCase().includes(query) ||
          p.prenom.toLowerCase().includes(query) ||
          p.num_securite_sociale.includes(query)
        );
      }
      
      if (this.filterEtatCivil) {
        filtered = filtered.filter(p => p.etat_civile === this.filterEtatCivil);
      }
      
      return filtered;
    },

    totalPages() {
      return Math.ceil(this.filteredPatients.length / this.perPage);
    },

    startIndex() {
      return (this.currentPage - 1) * this.perPage;
    },

    endIndex() {
      return this.startIndex + this.perPage;
    },

    paginatedPatients() {
      return this.filteredPatients.slice(this.startIndex, this.endIndex);
    },

    visiblePages() {
      const pages = [];
      const maxVisible = 5;
      let start = Math.max(1, this.currentPage - Math.floor(maxVisible / 2));
      let end = Math.min(this.totalPages, start + maxVisible - 1);
      
      if (end - start < maxVisible - 1) {
        start = Math.max(1, end - maxVisible + 1);
      }
      
      for (let i = start; i <= end; i++) {
        pages.push(i);
      }
      
      return pages;
    },
  },

  watch: {
    searchQuery() {
      this.currentPage = 1;
    },
    filterEtatCivil() {
      this.currentPage = 1;
    },
  },

  mounted() {
    this.fetchPatients();
    
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');
    if (message) {
      this.successMessage = decodeURIComponent(message);
      window.history.replaceState({}, document.title, window.location.pathname);
      setTimeout(() => {
        this.successMessage = null;
      }, 5000);
    }
  },

  methods: {
    async fetchPatients() {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await axios.get('/api/patients');
        
        if (response.data.success) {
          this.patients = response.data.data.data || response.data.data;
        } else {
          this.error = 'Erreur lors du chargement';
        }
      } catch (err) {
        console.error('Erreur:', err);
        this.error = 'Impossible de charger les patients';
      } finally {
        this.loading = false;
      }
    },

    async viewPatient(id) {
      try {
        const response = await axios.get(`/api/patients/${id}`);
        
        if (response.data.success) {
          this.selectedPatient = response.data.data;
          this.showModal = true;
        }
      } catch (err) {
        console.error('Erreur:', err);
        this.error = 'Impossible de charger les détails';
      }
    },

    closeModal() {
      this.showModal = false;
      this.selectedPatient = null;
    },

    confirmDelete(id, nom, prenom) {
      if (confirm(`Supprimer le patient ${prenom} ${nom} ?`)) {
        this.deletePatient(id);
      }
    },

    async deletePatient(id) {
      try {
        const response = await axios.delete(`/api/patients/${id}`);
        
        if (response.data.success) {
          this.successMessage = 'Patient supprimé avec succès';
          this.fetchPatients();
          setTimeout(() => {
            this.successMessage = null;
          }, 5000);
        }
      } catch (err) {
        console.error('Erreur:', err);
        this.error = 'Impossible de supprimer';
      }
    },

    goToPage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    },

    formatDate(date) {
      if (!date) return '';
      return new Date(date).toLocaleDateString('fr-FR');
    },
  },
};
</script>

<style scoped>
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #F8F9FA;
}

::-webkit-scrollbar-thumb {
  background: #877EFF;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #5D5FEF;
}
</style>
