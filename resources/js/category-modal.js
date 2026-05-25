export default function () {
    return {
        show: false,
        mode: 'create', // 'create' or 'edit'
        categoryId: null,
        name: '',
        color: '#b591ef',
        swatches: ['#b591ef', '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#EC4899', '#8B5CF6', '#64748B'],
        errors: {},
        categories: [],

        open(detail) {
            this.mode = detail?.mode || 'create';
            if (this.mode === 'edit' && detail?.category) {
                this.categoryId = detail.category.id;
                this.name = detail.category.name || '';
                this.color = detail.category.color || '#b591ef';
            } else {
                this.categoryId = null;
                this.name = '';
                this.color = '#b591ef';
            }
            this.errors = {};
            this.show = true;
        },

        closeModal() {
            this.show = false;
        },

        save() {
            this.errors = {};
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            const payload = {
                name: this.name,
                color: this.color
            };

            let url = '/categories';
            let method = 'POST';

            if (this.mode === 'edit') {
                url = `/categories/${this.categoryId}`;
                payload._method = 'PATCH';
            }

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(res => {
                if (res.status === 422) {
                    return res.json().then(data => { this.errors = data.errors || {}; throw new Error('Validation failed'); });
                }
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(data => {
                this.closeModal();
                // Dispatch event to reload categories in the sidebar
                window.dispatchEvent(new CustomEvent('reload-categories'));
            })
            .catch(err => console.error(err));
        },

        remove() {
            if (!confirm('Are you sure you want to delete this category? Events in this category will not be deleted.')) return;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            fetch(`/categories/${this.categoryId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ _method: 'DELETE' })
            })
            .then(res => {
                if (!res.ok) throw new Error('Failed to delete category');
                this.closeModal();
                window.dispatchEvent(new CustomEvent('reload-categories'));
            })
            .catch(err => alert('Failed to delete category: ' + err.message));
        }
    }
}
