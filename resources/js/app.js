import { initAnimations } from './animations/index.js';
import { initDeleteDialog } from './components/delete-dialog.js';
import { initDialogs } from './components/dialog.js';
import { initRupiahInputs } from './components/rupiah-input.js';
import { initDashboard } from './pages/dashboard.js';
import { initSettings } from './pages/settings.js';

initRupiahInputs();
initDeleteDialog();
initDashboard();
initSettings();
initDialogs();
initAnimations();
