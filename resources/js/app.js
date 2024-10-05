import './bootstrap';

import Alpine from 'alpinejs';
import YouTubePlayer from 'youtube-player';
import persist from '@alpinejs/persist'

Alpine.plugin(persist)


window.YouTubePlayer = YouTubePlayer
window.Alpine = Alpine;

Alpine.start();
