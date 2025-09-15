<?php
	
	function buildMenuSwitcher(array $translations, $showFlags=true): string {
		$languageSwitcher    = '';
		if(count($translations) > 0){
			$languageSwitcher .= '<div class="cs-language-switcher-box">' . PHP_EOL;
			$languageSwitcher .= '<ul class="cs-language-switcher__list">' . PHP_EOL;
			foreach($translations as $iso2Land => $translation){
				$activeInsignia    = $translation['current_lang'] ? "<span class='cs-active-indicator'></span>" : '';
				$activeIndicator   = $translation['current_lang'] ? 'cs-active-indicator' : '';
				$flagTitle         = __('Flag', 'csk')  . ' ' . $translation['name'];
				$linkClass         = $translation['current_lang'] ? 'cs-language-switcher__link cs-language-switcher__link-active' : 'cs-language-switcher__link';
				$listItemClass     = $translation['current_lang'] ? 'cs-language-switcher__list-item cs-language-switcher__list-item-active' : 'cs-language-switcher__list-item';
				$languageSwitcher .= '<li class="' . $listItemClass . ' ">' . PHP_EOL;
				$languageSwitcher .= '<a class="' . $linkClass . '" href="' . $translation['url'] . '">' . PHP_EOL;
				
				if($showFlags){
					$languageSwitcher .= '<span class="cs-language-switcher__flag-box">' . PHP_EOL;
					$languageSwitcher .= '<img class="cs-language-switcher__flag" alt="' . $flagTitle . '" src="' . $translation['flag'] . '">' . PHP_EOL;
					$languageSwitcher .= '</span>' . PHP_EOL;
				}
				
				# $languageSwitcher .= '<span class="cs-language-switcher__link-text' . $activeIndicator . '">' . $translation['name'] . '</span>' . PHP_EOL;
				$languageSwitcher .= '<span class="cs-language-switcher__link-content"><span class="cs-language-switcher__link-text">' . $translation['name'] . '</span>' . $activeInsignia . '</span>' . PHP_EOL;
				$languageSwitcher .= '</a>' . PHP_EOL;
				$languageSwitcher .= '</li>' . PHP_EOL;
			}
			$languageSwitcher .= '</ul>' . PHP_EOL;
			$languageSwitcher .= '</diiv>' . PHP_EOL;
		}
		return $languageSwitcher;
	}