import { defineStore } from 'pinia'

// Bootstrap data injected by Admin::enqueue_assets() via wp_localize_script.
// Falls back to sane values so the store is testable outside WordPress.
const bootstrap = window.aioseoProject || { restUrl: '', nonce: '' }

// Each admin screen owns its own store. Route contracts here must match the
// REST routes registered in src/Api/Api.php.
export const useSettingsStore = defineStore('settings', {
	state: () => ({
		settings: {},
		loading: false,
		saving: false,
	}),
	actions: {
		async fetch() {
			this.loading = true
			try {
				const res = await fetch(`${bootstrap.restUrl}/settings`, {
					headers: { 'X-WP-Nonce': bootstrap.nonce },
				})
				this.settings = await res.json()
			} finally {
				this.loading = false
			}
		},
		async save() {
			this.saving = true
			try {
				const res = await fetch(`${bootstrap.restUrl}/settings`, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': bootstrap.nonce,
					},
					body: JSON.stringify(this.settings),
				})
				this.settings = await res.json()
			} finally {
				this.saving = false
			}
		},
	},
})
