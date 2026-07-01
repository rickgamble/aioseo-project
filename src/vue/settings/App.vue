<script setup>
import { onMounted } from 'vue'
import { useSettingsStore } from './store'

const store = useSettingsStore()

onMounted(() => {
	store.fetch()
})
</script>

<template>
	<div class="aioseo-project-settings">
		<h1>AIOSEO Project</h1>

		<p v-if="store.loading">Loading…</p>

		<form v-else @submit.prevent="store.save">
			<p>
				<label>
					Title separator
					<input v-model="store.settings.separator" type="text" />
				</label>
			</p>

			<p>
				<label>
					Home description
					<textarea v-model="store.settings.home_description" rows="3" />
				</label>
			</p>

			<p>
				<label>
					<input v-model="store.settings.noindex_search" type="checkbox" />
					Noindex search results
				</label>
			</p>

			<button type="submit" :disabled="store.saving">
				{{ store.saving ? 'Saving…' : 'Save changes' }}
			</button>
		</form>
	</div>
</template>
