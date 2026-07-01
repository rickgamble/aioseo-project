import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'

// Mount the settings SPA into the node rendered by Admin::render_page().
const mount = document.getElementById('aioseo-project-app')
if (mount) {
	const app = createApp(App)
	app.use(createPinia())
	app.mount(mount)
}
