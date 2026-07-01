import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// Each admin screen is its own Vue entry point. Add a key here per screen;
// the PHP admin layer enqueues `dist/<name>.js` / `dist/<name>.css`.
const entries = {
	settings: 'src/vue/settings/main.js',
}

export default defineConfig({
	plugins: [vue()],
	resolve: {
		alias: {
			'@': fileURLToPath(new URL('./src/vue', import.meta.url)),
		},
	},
	build: {
		outDir: 'dist',
		emptyOutDir: true,
		manifest: true,
		rollupOptions: {
			input: entries,
			output: {
				entryFileNames: '[name].js',
				chunkFileNames: 'chunks/[name]-[hash].js',
				assetFileNames: '[name].[ext]',
			},
		},
	},
	test: {
		environment: 'jsdom',
		include: ['tests/js/**/*.spec.js'],
	},
})
