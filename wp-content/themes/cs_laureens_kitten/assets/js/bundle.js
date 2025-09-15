// MOBILE MENU
// FUNCTIONS

const buildMobileMenu = () => {
	// GET MAIN NAVIGATION MENU WRAPPER
	const navMenu = document.querySelector('ul.cs-nav-list');
	// CLONE THE MENU INSIDE THE MOBILE MENU WRAPPER
	const clonedMenu = navMenu === null || navMenu === void 0 ? void 0 : navMenu.cloneNode(true);
	const body = document.querySelector('body');
	
	// UPDATE THE CLONED MENU CLASS AS WELL AS THOSE OF ITS CHILDREN
	const wrapper = document.createElement('div');
	
	// GRAB LANGUAGE SWITCHER FOR MOBILE;
	const langSwitcherMobile = getLanguageSwitcherForMobile();
	
	wrapper.classList.add('cs-mobile-menu-wrapper');
	
	// FIRST ADD THE LANGUAGE SWITCHER TO THE WRAPPER:
	langSwitcherMobile === null || langSwitcherMobile === void 0 ? void 0 : wrapper.appendChild(langSwitcherMobile);
	console.log({langSwitcherMobile});
	
	wrapper === null || wrapper === void 0 ? void 0 : wrapper.appendChild(clonedMenu);
	body === null || body === void 0 ? void 0 : body.append(wrapper);
	clonedMenu.classList.remove('cs-menu-box');
	clonedMenu.classList.add('cs-menu-box--mobile');
	return wrapper;
};

const toggleMobileNavBlock = () => {
	const menuToggle = document.querySelector('.cs-mobile-trigger');
	if (menuToggle) {
		let cssClasses = ['cs-mobile-menu-open', 'cs-mobile-menu-close'];
		menuToggle.addEventListener('click', (evt) => {
			evt.stopPropagation();
			console.log(`MENU TOGGLE CLICKED`, menuToggle);
			// REMOVE ANY EXISTING MOBILE MENU WRAPPER
			let mobileMenuBlock = document.querySelector('.cs-mobile-menu-wrapper');
			// let openMobileMenuBlock = document.querySelector('.cs-mobile-menu-open');
			
			if (!mobileMenuBlock) {
				mobileMenuBlock = buildMobileMenu();
			}
			mobileMenuBlock.classList.add(cssClasses[0]);
			mobileMenuBlock.classList.remove(cssClasses[1]);
			cssClasses = cssClasses.reverse();
			if (mobileMenuBlock.classList.contains('cs-mobile-menu-close')) {
				mobileMenuBlock.addEventListener('animationend', () => {
					mobileMenuBlock.remove();
				});
			}
			/*if (openMobileMenuBlock) {
				openMobileMenuBlock.addEventListener('click', (evt) => evt.stopPropagation());
				openMobileMenuBlock.addEventListener('touchstart', (evt) => evt.stopPropagation());
			}*/
		});
	}
};

const removeOrHideAllOpenSubMenus = () => {
	// const allPossibleSubMenus = document.querySelectorAll('.cs-nav-list-item ul');
	const allPossibleSubMenus = document.querySelectorAll('.cs-nav-list>li.menu-item ul');

	// console.log({allPossibleSubMenus});
	if (allPossibleSubMenus && allPossibleSubMenus.length > 0) {
		allPossibleSubMenus.forEach(menu => {
			menu.classList.remove('cs-sub-menu--show');
		});
	}
};

const getLanguageSwitcherForMobile = () => {
	const originalSwitcher = document.querySelector('.cs-language-switcher__list'); // ('.cs-language-switcher-box');
	return originalSwitcher === null || originalSwitcher === void 0 ? void 0 : originalSwitcher.cloneNode(true);
};

/*
const isElementOrChildThereof = (targetNode, comparedNode) => {
	// cs-mobile-menu-wrapper cs-mobile-menu-open
};

const checkClickedElementAndReact = (evt) => {
	const clickParts = {
		TARGET: evt.target,
		CURRENT_TARGET: evt.currentTarget
	};
	const isHit = isElementOrChildThereof(evt.target, )
	console.log({clickParts});
};
*/

const removeMobileNavOnClickOutside = () => {
	const checkClickedElementAndReact = (evt) => {
		const tapClickTarget = evt.target;
		const whiteListedClasses = [
			'cs-mobile-trigger--icon',
			'cs-mobile-menu-wrapper',
			'cs-mobile-menu-open',
			'cs-mobile-menu-close',
			'cs-nav-list',
			'mobile-sub-menu-item',
			'cs-menu-box--mobile',
			'cs-nav-list-item',
			'menu-item',
			'cs-mobile-trigger',
			'cs-mobile-trigger-rect',
			'cs-mobile-trigger-graphics',
			'cs-nav-link',
			'cs-nav-link-text',
		];
		
		const targetIsWhiteListed = () => {
			// const mobileMenu = document.querySelector(".cs-mobile-menu-wrapper");
			const cssClasses = ['cs-mobile-menu-open', 'cs-mobile-menu-close'];
			const targetClasses = tapClickTarget.classList;
			const openMobileMenuBlock = document.querySelector('.cs-mobile-menu-wrapper');
			// const openMobileMenuBlock = document.querySelector('.cs-mobile-menu-open');
			
			console.log(`TARGET-CLASSES`, targetClasses);
			console.log(`TARGET-OBJECT`, tapClickTarget);
			
			if (targetClasses.length > 0) {
				targetClasses.forEach(targetClass => {
					if (!whiteListedClasses.includes(targetClass)) {
						if (openMobileMenuBlock) {
							openMobileMenuBlock.classList.remove(cssClasses[0]);
							openMobileMenuBlock.classList.add(cssClasses[1]);
							
							openMobileMenuBlock.addEventListener('animationend', () => {
								openMobileMenuBlock.remove();
							});
							// if (mobileMenuBlock.classList.contains('cs-mobile-menu-close')) {}
						}
					}
				});
			}
		};
		// console.log({clickParts});
		
		targetIsWhiteListed();
	};
	
	document.addEventListener('click', checkClickedElementAndReact);
	document.addEventListener('touchstart', checkClickedElementAndReact);
};

const queueSubMenuRemovalOnMouseOut = ()=> {
	const whiteListedClasses = [
		'cs-nav-list',
		'cs-nav-list__sub',
		'cs-main-header',
		'cs-nav-list-item',
		'menu-item',
		'cs-nav-link',
		'cs-nav-link-text',
	];
	const subMenuBlocks = document.querySelectorAll('.cs-nav-list>li.menu-item>ul.sub-menu'); // ('.cs-nav-list__sub');
	if(subMenuBlocks) {
		subMenuBlocks.forEach( subMenuBlock => {
			subMenuBlock.addEventListener('mouseout', (evt) => {
				const targetElement = evt.target;
				const targetCssClasses = targetElement.classList;
				
				targetCssClasses.forEach( targetCssClass => {
					const hoveredItemIsNotWhiteListed = !(whiteListedClasses.includes(targetCssClass));
					if(hoveredItemIsNotWhiteListed) {
						subMenuBlock.classList.remove('cs-sub-menu--show');
					}
				});
				
			});
		});
	}
};

const manageDesktopSubMenus = () => {
	const navLinks = document.querySelectorAll('.cs-nav-list>li.menu-item');
	// const navLinks = document.querySelectorAll('.cs-nav-list-item', 'li.menu-item');

	if (navLinks && navLinks.length > 0) {
		navLinks.forEach(navLink => {
			const menuHasChildren = navLink.children && navLink.children.length > 0;
			navLink.addEventListener('mouseover', () => {
				removeOrHideAllOpenSubMenus();
				
				if (menuHasChildren) {
					const subMenu = navLink.querySelector('ul');
					if (subMenu) {
						// console.log({MOUSE_OVER: 'MOUSING OVER NAV LINK', SUB_MENU: subMenu});
						subMenu.classList.add('cs-sub-menu--show');
						queueSubMenuRemovalOnMouseOut();
					}
				}
			});
			
			navLink.addEventListener('mouseout', () => {
				// console.log({MOUSEOUT: 'MOUSING OUT OF NAV LINK'});
			});
		})
	}
}

window.addEventListener('load', () => {
	toggleMobileNavBlock();
	manageDesktopSubMenus();
	// removeMobileNavOnClickOutside();
	queueSubMenuRemovalOnMouseOut();
	
});

console.log('Yeah!!!')