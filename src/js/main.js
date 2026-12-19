import { menuToggler, menuSticky } from './navigation.js';
import { formhandling } from './formhandling.js';
import { showParticipants } from './show-participants.js';

jQuery(function ($) {
	menuToggler($);
	menuSticky($);
	formhandling($);
	showParticipants($);
});
