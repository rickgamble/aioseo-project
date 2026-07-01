import { beforeEach, describe, expect, it, vi } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useSettingsStore } from '@/settings/store'

describe('settings store', () => {
	beforeEach(() => {
		setActivePinia(createPinia())
	})

	it('loads settings from the REST endpoint', async () => {
		global.fetch = vi.fn().mockResolvedValue({
			json: async () => ({ separator: '|' }),
		})

		const store = useSettingsStore()
		await store.fetch()

		expect(store.settings.separator).toBe('|')
		expect(store.loading).toBe(false)
	})
})
