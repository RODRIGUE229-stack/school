// ================================================
// IUPM Platform - JavaScript Main
// ================================================

// Use Apache (port 80) serving the backend under htdocs
const API_URL = 'http://localhost/school/iupm-platform/backend/api.php';

// ================================================
// UTILITY FUNCTIONS
// ================================================

/**
 * Faire une requête API
 */
async function apiCall(action, method = 'GET', data = null) {
    try {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            }
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        let url = `${API_URL}?action=${action}`;
        const response = await fetch(url, options);
        const result = await response.json();

        return result;
    } catch (error) {
        console.error('Erreur API:', error);
        return { success: false, message: 'Erreur de communication avec le serveur' };
    }
}

/**
 * Afficher une alerte
 */
function showAlert(message, type = 'success', containerId = 'alerts-container') {
    const container = document.getElementById(containerId);
    if (!container) return;

    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <span>${message}</span>
        <button type="button" class="alert-close">&times;</button>
    `;

    alert.querySelector('.alert-close').addEventListener('click', () => {
        alert.remove();
    });

    container.appendChild(alert);

    // Auto-fermer après 5 secondes
    setTimeout(() => {
        alert.remove();
    }, 5000);
}

/**
 * Formater la taille du fichier
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

/**
 * Formater la date
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return date.toLocaleDateString('fr-FR', options);
}

/**
 * Charger les données de référence (licences, filières, etc.)
 */
async function loadReferenceData(targetType) {
    try {
        const result = await apiCall(`get_${targetType}`);
        return result[targetType] || [];
    } catch (error) {
        console.error(`Erreur lors du chargement des ${targetType}:`, error);
        return [];
    }
}

// ================================================
// INTERFACE ÉTUDIANT
// ================================================

const StudentInterface = {
    epreuves: [],

    /**
     * Initialiser l'interface étudiant
     */
    async init() {
        await this.loadFilters();
        await this.loadEpreuves();
        this.attachEventListeners();
    },

    /**
     * Charger les filtres
     */
    async loadFilters() {
        try {
            // Licences
            const licences = await loadReferenceData('licences');
            const licenceSelect = document.getElementById('filter-licence');
            licences.forEach(lic => {
                const option = document.createElement('option');
                option.value = lic.id;
                option.textContent = lic.nom;
                licenceSelect.appendChild(option);
            });

            // Filières
            const filieres = await loadReferenceData('filieres');
            const filiereSelect = document.getElementById('filter-filiere');
            filieres.forEach(fil => {
                const option = document.createElement('option');
                option.value = fil.id;
                option.textContent = fil.nom;
                filiereSelect.appendChild(option);
            });

            // Matières
            const matieres = await loadReferenceData('matieres');
            const matiereSelect = document.getElementById('filter-matiere');
            matieres.forEach(mat => {
                const option = document.createElement('option');
                option.value = mat.id;
                option.textContent = mat.nom;
                matiereSelect.appendChild(option);
            });

            // Semestres
            const semestres = await loadReferenceData('semestres');
            const semestreSelect = document.getElementById('filter-semestre');
            semestres.forEach(sem => {
                const option = document.createElement('option');
                option.value = sem.id;
                option.textContent = sem.nom;
                semestreSelect.appendChild(option);
            });

            // Années
            const annees = await loadReferenceData('annees');
            const anneeSelect = document.getElementById('filter-annee');
            annees.forEach(annee => {
                const option = document.createElement('option');
                option.value = annee.id;
                option.textContent = annee.annee;
                anneeSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Erreur lors du chargement des filtres:', error);
        }
    },

    /**
     * Charger les épreuves
     */
    async loadEpreuves() {
        try {
            const result = await apiCall('get_epreuves');
            this.epreuves = result.epreuves || [];
            this.displayEpreuves(this.epreuves);
        } catch (error) {
            console.error('Erreur lors du chargement des épreuves:', error);
            showAlert('Erreur lors du chargement des épreuves', 'error');
        }
    },

    /**
     * Afficher les épreuves
     */
    displayEpreuves(epreuves) {
        const container = document.getElementById('epreuves-container');
        container.innerHTML = '';

        if (epreuves.length === 0) {
            container.innerHTML = '<div class="card" style="grid-column: 1/-1; text-align: center;"><p>Aucune épreuve trouvée</p></div>';
            return;
        }

        epreuves.forEach(epreuve => {
            const card = document.createElement('div');
            card.className = 'card';
            card.innerHTML = `
                <h3 class="card-title">${epreuve.titre}</h3>
                <p class="card-subtitle">${epreuve.type_epreuve}</p>
                
                <div style="color: #666; font-size: 0.9rem; margin: 1rem 0;">
                    <p><strong>Matière:</strong> ${epreuve.matiere}</p>
                    <p><strong>Filière:</strong> ${epreuve.filiere}</p>
                    <p><strong>Licence:</strong> ${epreuve.licence}</p>
                    <p><strong>Semestre:</strong> ${epreuve.semestre}</p>
                    <p><strong>Année:</strong> ${epreuve.annee}</p>
                </div>

                <div class="card-meta">
                    <span>👁️ ${epreuve.nombre_vues} vues</span>
                    <span>⬇️ ${epreuve.nombre_telecharges} téléchargements</span>
                    <span>📄 ${epreuve.type_fichier.toUpperCase()}</span>
                </div>

                <div class="card-actions">
                    <button class="btn btn-primary btn-small" onclick="StudentInterface.downloadEpreuve(${epreuve.id}, '${epreuve.titre}')">
                        ⬇️ Télécharger
                    </button>
                </div>
            `;
            container.appendChild(card);
        });
    },

    /**
     * Télécharger une épreuve
     */
    async downloadEpreuve(epreuveId, titre) {
        try {
            window.location.href = `${API_URL}?action=telecharger&id=${epreuveId}`;
            showAlert('Téléchargement en cours...', 'info');
        } catch (error) {
            console.error('Erreur lors du téléchargement:', error);
            showAlert('Erreur lors du téléchargement', 'error');
        }
    },

    /**
     * Filtrer les épreuves
     */
    filterEpreuves() {
        const licenceId = document.getElementById('filter-licence').value;
        const filiereId = document.getElementById('filter-filiere').value;
        const matiereId = document.getElementById('filter-matiere').value;
        const semestreId = document.getElementById('filter-semestre').value;
        const anneeId = document.getElementById('filter-annee').value;
        const searchTerm = document.getElementById('search-input').value.toLowerCase();

        let filtered = this.epreuves.filter(epreuve => {
            const matchLicence = !licenceId || epreuve.licence_id == licenceId;
            const matchFiliere = !filiereId || epreuve.filiere_id == filiereId;
            const matchMatiere = !matiereId || epreuve.matiere_id == matiereId;
            const matchSemestre = !semestreId || epreuve.semestre_id == semestreId;
            const matchAnnee = !anneeId || epreuve.annee_id == anneeId;
            const matchSearch = !searchTerm || epreuve.titre.toLowerCase().includes(searchTerm) || epreuve.matiere.toLowerCase().includes(searchTerm);

            return matchLicence && matchFiliere && matchMatiere && matchSemestre && matchAnnee && matchSearch;
        });

        this.displayEpreuves(filtered);
    },

    /**
     * Attacher les événements
     */
    attachEventListeners() {
        document.getElementById('filter-licence').addEventListener('change', () => this.filterEpreuves());
        document.getElementById('filter-filiere').addEventListener('change', () => this.filterEpreuves());
        document.getElementById('filter-matiere').addEventListener('change', () => this.filterEpreuves());
        document.getElementById('filter-semestre').addEventListener('change', () => this.filterEpreuves());
        document.getElementById('filter-annee').addEventListener('change', () => this.filterEpreuves());
        document.getElementById('search-input').addEventListener('keyup', () => this.filterEpreuves());
    }
};

// ================================================
// INTERFACE ADMINISTRATEUR
// ================================================

const AdminInterface = {
    currentAdminId: null,
    deleteEpreuveId: null,

    /**
     * Initialiser le dashboard admin
     */
    async init() {
        await this.checkAuthentication();
        this.attachEventListeners();
    },

    /**
     * Vérifier l'authentification
     */
    async checkAuthentication() {
        const result = await apiCall('check_auth');

        if (result.authenticated) {
            this.currentAdminId = result.admin.id;
            document.getElementById('admin-username').textContent = `👤 ${result.admin.username}`;
            this.showAdminPanel();
            await this.loadAdminData();
        } else {
            this.showLoginForm();
        }
    },

    /**
     * Afficher le formulaire de connexion
     */
    showLoginForm() {
        document.getElementById('login-section').style.display = 'flex';
        document.getElementById('admin-section').style.display = 'none';
    },

    /**
     * Afficher le panel admin
     */
    showAdminPanel() {
        document.getElementById('login-section').style.display = 'none';
        document.getElementById('admin-section').style.display = 'block';
    },

    /**
     * Charger les données du dashboard
     */
    async loadAdminData() {
        try {
            // Charger les statistiques
            const stats = await apiCall('get_statistiques');
            if (stats.success) {
                document.getElementById('stat-epreuves').textContent = stats.stats.total_epreuves;
                document.getElementById('stat-vues').textContent = stats.stats.total_vues;
                document.getElementById('stat-telecharges').textContent = stats.stats.total_telecharges;
            }

            // Charger les données pour les dropdowns
            await this.loadFormSelects();
            await this.loadEpreuvesList();
        } catch (error) {
            console.error('Erreur lors du chargement des données admin:', error);
        }
    },

    /**
     * Charger les sélecteurs du formulaire
     */
    async loadFormSelects() {
        try {
            // Licences
            const licences = await loadReferenceData('licences');
            const licenceSelect = document.getElementById('add-licence');
            licences.forEach(lic => {
                const option = document.createElement('option');
                option.value = lic.id;
                option.textContent = lic.nom;
                licenceSelect.appendChild(option);
            });

            // Types d'épreuves
            const types = await loadReferenceData('types_epreuves');
            const typeSelect = document.getElementById('add-type');
            types.forEach(type => {
                const option = document.createElement('option');
                option.value = type.id;
                option.textContent = type.nom;
                typeSelect.appendChild(option);
            });

            // Semestres
            const semestres = await loadReferenceData('semestres');
            const semestreSelect = document.getElementById('add-semestre');
            semestres.forEach(sem => {
                const option = document.createElement('option');
                option.value = sem.id;
                option.textContent = sem.nom;
                semestreSelect.appendChild(option);
            });

            // Années
            const annees = await loadReferenceData('annees');
            const anneeSelect = document.getElementById('add-annee');
            annees.forEach(annee => {
                const option = document.createElement('option');
                option.value = annee.id;
                option.textContent = annee.annee;
                anneeSelect.appendChild(option);
            });

            // Licences pour filtres de liste
            const listLicenceSelect = document.getElementById('list-filter-licence');
            licences.forEach(lic => {
                const option = document.createElement('option');
                option.value = lic.id;
                option.textContent = lic.nom;
                listLicenceSelect.appendChild(option);
            });

            // Années pour filtres de liste
            const listAnneeSelect = document.getElementById('list-filter-annee');
            annees.forEach(annee => {
                const option = document.createElement('option');
                option.value = annee.id;
                option.textContent = annee.annee;
                listAnneeSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Erreur lors du chargement des sélecteurs:', error);
        }
    },

    /**
     * Charger la liste des épreuves
     */
    async loadEpreuvesList() {
        try {
            const result = await apiCall('get_epreuves');
            this.displayEpreuvesList(result.epreuves || []);
        } catch (error) {
            console.error('Erreur lors du chargement de la liste:', error);
            showAlert('Erreur lors du chargement des épreuves', 'error', 'admin-alerts');
        }
    },

    /**
     * Afficher la liste des épreuves
     */
    displayEpreuvesList(epreuves) {
        const container = document.getElementById('epreuves-list-container');
        container.innerHTML = '';

        if (epreuves.length === 0) {
            container.innerHTML = '<p style="text-align: center; padding: 2rem;">Aucune épreuve</p>';
            return;
        }

        const table = document.createElement('table');
        table.innerHTML = `
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Matière</th>
                    <th>Type</th>
                    <th>Année</th>
                    <th>Vues</th>
                    <th>Téléchargements</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ${epreuves.map(epreuve => `
                    <tr>
                        <td>${epreuve.titre}</td>
                        <td>${epreuve.matiere}</td>
                        <td><span class="badge badge-primary">${epreuve.type_epreuve}</span></td>
                        <td>${epreuve.annee}</td>
                        <td>${epreuve.nombre_vues}</td>
                        <td>${epreuve.nombre_telecharges}</td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-secondary btn-small" onclick="AdminInterface.editEpreuve(${epreuve.id})">✏️ Éditer</button>
                                <button class="btn btn-danger btn-small" onclick="AdminInterface.showDeleteConfirm(${epreuve.id}, '${epreuve.titre}')">🗑️ Supprimer</button>
                            </div>
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        `;
        container.appendChild(table);
    },

    /**
     * Gérer le changement de licence dans le formulaire
     */
    async onLicenceChange() {
        const licenceId = document.getElementById('add-licence').value;
        const filiereSelect = document.getElementById('add-filiere');
        filiereSelect.innerHTML = '<option value="">Sélectionner une filière</option>';

        if (licenceId) {
            try {
                const result = await apiCall(`get_filieres?filiere_id=${licenceId}`);
                (result.filieres || []).forEach(fil => {
                    const option = document.createElement('option');
                    option.value = fil.id;
                    option.textContent = fil.nom;
                    filiereSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Erreur:', error);
            }
        }
    },

    /**
     * Gérer le changement de filière dans le formulaire
     */
    async onFiliereChange() {
        const filiereId = document.getElementById('add-filiere').value;
        const matiereSelect = document.getElementById('add-matiere');
        matiereSelect.innerHTML = '<option value="">Sélectionner une matière</option>';

        if (filiereId) {
            try {
                const result = await apiCall(`get_matieres?filiere_id=${filiereId}`);
                (result.matieres || []).forEach(mat => {
                    const option = document.createElement('option');
                    option.value = mat.id;
                    option.textContent = mat.nom;
                    matiereSelect.appendChild(option);
                });
            } catch (error) {
                console.error('Erreur:', error);
            }
        }
    },

    /**
     * Ajouter une épreuve
     */
    async addEpreuve(event) {
        event.preventDefault();

        const titre = document.getElementById('add-titre').value;
        const matiereId = document.getElementById('add-matiere').value;
        const typeId = document.getElementById('add-type').value;
        const semestreId = document.getElementById('add-semestre').value;
        const anneeId = document.getElementById('add-annee').value;
        const file = document.getElementById('add-fichier').files[0];

        if (!titre || !matiereId || !typeId || !semestreId || !anneeId || !file) {
            showAlert('Veuillez remplir tous les champs', 'warning', 'admin-alerts');
            return;
        }

        try {
            // Uploader le fichier
            const formData = new FormData();
            formData.append('file', file);

            const uploadResponse = await fetch(`${API_URL}?action=upload`, {
                method: 'POST',
                body: formData
            });

            const uploadResult = await uploadResponse.json();

            if (!uploadResult.success) {
                showAlert('Erreur lors de l\'upload: ' + uploadResult.message, 'error', 'admin-alerts');
                return;
            }

            // Ajouter l'épreuve à la BD
            const epreuveData = {
                titre: titre,
                matiere_id: parseInt(matiereId),
                type_id: parseInt(typeId),
                semester_id: parseInt(semestreId),
                annee_id: parseInt(anneeId),
                chemin_fichier: uploadResult.filepath,
                type_fichier: uploadResult.extension,
                taille_fichier: uploadResult.size
            };

            const result = await apiCall('add_epreuve', 'POST', epreuveData);

            if (result.success) {
                showAlert('Épreuve ajoutée avec succès!', 'success', 'admin-alerts');
                document.getElementById('add-epreuve-form').reset();
                await this.loadAdminData();
            } else {
                showAlert('Erreur: ' + result.message, 'error', 'admin-alerts');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showAlert('Erreur lors de l\'ajout de l\'épreuve', 'error', 'admin-alerts');
        }
    },

    /**
     * Afficher la confirmation de suppression
     */
    showDeleteConfirm(epreuveId, titre) {
        this.deleteEpreuveId = epreuveId;
        const modal = document.getElementById('delete-modal');
        modal.querySelector('.modal-title').textContent = `Supprimer: ${titre}`;
        modal.classList.add('active');
    },

    /**
     * Confirmer la suppression
     */
    async confirmDelete() {
        if (!this.deleteEpreuveId) return;

        try {
            const result = await apiCall('delete_epreuve', 'POST', { id: this.deleteEpreuveId });

            if (result.success) {
                showAlert('Épreuve supprimée!', 'success', 'admin-alerts');
                document.getElementById('delete-modal').classList.remove('active');
                await this.loadEpreuvesList();
            } else {
                showAlert('Erreur: ' + result.message, 'error', 'admin-alerts');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showAlert('Erreur lors de la suppression', 'error', 'admin-alerts');
        }
    },

    /**
     * Modifier une épreuve (placeholder)
     */
    editEpreuve(epreuveId) {
        showAlert('Fonction à implémenter', 'info', 'admin-alerts');
    },

    /**
     * Gérer le login
     */
    async handleLogin(event) {
        event.preventDefault();

        const username = document.getElementById('login-username').value;
        const password = document.getElementById('login-password').value;

        try {
            const result = await apiCall('login', 'POST', { username, password });

            if (result.success) {
                showAlert('Connexion réussie!', 'success', 'login-alerts');
                setTimeout(() => {
                    this.checkAuthentication();
                }, 500);
            } else {
                showAlert('Erreur: ' + result.message, 'error', 'login-alerts');
            }
        } catch (error) {
            console.error('Erreur:', error);
            showAlert('Erreur lors de la connexion', 'error', 'login-alerts');
        }
    },

    /**
     * Gérer le logout
     */
    async handleLogout() {
        try {
            const result = await apiCall('logout');
            if (result.success) {
                this.showLoginForm();
                document.getElementById('login-form').reset();
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    },

    /**
     * Attacher les événements
     */
    attachEventListeners() {
        // Login
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }

        // Logout
        const logoutBtn = document.getElementById('btn-logout');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => this.handleLogout());
        }

        // Add épreuve
        const addForm = document.getElementById('add-epreuve-form');
        if (addForm) {
            addForm.addEventListener('submit', (e) => this.addEpreuve(e));
        }

        // Licence change
        const licenceSelect = document.getElementById('add-licence');
        if (licenceSelect) {
            licenceSelect.addEventListener('change', () => this.onLicenceChange());
        }

        // Filière change
        const filiereSelect = document.getElementById('add-filiere');
        if (filiereSelect) {
            filiereSelect.addEventListener('change', () => this.onFiliereChange());
        }

        // Tabs
        const tabBtns = document.querySelectorAll('.tab-btn');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                // Remove active from all tabs
                tabBtns.forEach(b => {
                    b.style.background = '#ecf0f1';
                    b.style.color = '#333';
                });
                // Add active to clicked tab
                e.target.style.background = '#667eea';
                e.target.style.color = 'white';

                // Hide all tab contents
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.style.display = 'none';
                });
                // Show selected tab
                const tabName = e.target.dataset.tab;
                document.getElementById(`tab-${tabName}`).style.display = 'block';
            });
        });

        // Delete modal
        const deleteModal = document.getElementById('delete-modal');
        if (deleteModal) {
            deleteModal.querySelector('.modal-close').addEventListener('click', () => {
                deleteModal.classList.remove('active');
            });

            document.getElementById('cancel-delete').addEventListener('click', () => {
                deleteModal.classList.remove('active');
            });

            document.getElementById('confirm-delete').addEventListener('click', () => {
                this.confirmDelete();
            });
        }

        // List filters
        const listSearchBtn = document.getElementById('list-search');
        if (listSearchBtn) {
            listSearchBtn.addEventListener('keyup', () => this.filterEpreuvesList());
        }

        const listFilterAnnee = document.getElementById('list-filter-annee');
        if (listFilterAnnee) {
            listFilterAnnee.addEventListener('change', () => this.filterEpreuvesList());
        }
    },

    /**
     * Filtrer la liste des épreuves
     */
    async filterEpreuvesList() {
        const searchTerm = document.getElementById('list-search').value.toLowerCase();
        const anneeId = document.getElementById('list-filter-annee').value;

        try {
            let url = 'get_epreuves';
            if (anneeId) {
                url += `?annee_id=${anneeId}`;
            }

            const result = await apiCall(url);
            let epreuves = result.epreuves || [];

            if (searchTerm) {
                epreuves = epreuves.filter(e => 
                    e.titre.toLowerCase().includes(searchTerm) || 
                    e.matiere.toLowerCase().includes(searchTerm)
                );
            }

            this.displayEpreuvesList(epreuves);
        } catch (error) {
            console.error('Erreur:', error);
        }
    }
};
