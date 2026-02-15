import './bootstrap';
import Alpine from 'alpinejs';

// Évite la double initialisation d'Alpine
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

// Fonctions spécifiques aux membres
const MemberManagement = {
    initImagePreview() {
        const inputs = document.querySelectorAll('.avatar-upload input[type="file"]');
        if (inputs.length === 0) return;

        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const preview = this.closest('.avatar-upload')?.querySelector('.avatar-preview div');
                if (preview && this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.style.backgroundImage = `url(${e.target.result})`;
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
    },

    initFormValidation() {
        const forms = document.querySelectorAll('form.member-form');
        if (forms.length === 0) return;

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                let isValid = true;

                form.querySelectorAll('[required]').forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('border-red-500');
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires');
                }
            });
        });
    }
};

// Initialisation globale
document.addEventListener('DOMContentLoaded', () => {
    // Initialise les fonctionnalités si les éléments existent
    if (document.querySelector('.avatar-upload')) {
        MemberManagement.initImagePreview();
        MemberManagement.initFormValidation();
    }

    // Gestion des sous-menus
    document.querySelectorAll('.submenu > a').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const submenu = this.nextElementSibling;
            if (submenu) {
                submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
            }
        });
    });
});
