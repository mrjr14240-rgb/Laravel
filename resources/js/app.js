import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

window.Alpine = Alpine;
window.Swal = Swal;

document.addEventListener('alpine:init', () => {
	Alpine.data('adminShell', () => ({
		sidebarOpen: false,
		sidebarCollapsed: false,

		init() {
			try {
				this.sidebarCollapsed = JSON.parse(localStorage.getItem('sidebarCollapsed') ?? 'false');
			} catch {
				this.sidebarCollapsed = false;
			}
		},

		toggleSidebar() {
			this.sidebarOpen = !this.sidebarOpen;
		},

		closeSidebar() {
			this.sidebarOpen = false;
		},

		toggleCollapse() {
			this.sidebarCollapsed = !this.sidebarCollapsed;
			localStorage.setItem('sidebarCollapsed', JSON.stringify(this.sidebarCollapsed));
		},
	}));
});

Alpine.start();

// Flash notifications (server-side -> client-side)
if (window.__FLASH_STATUS__) {
	Swal.fire({
		toast: true,
		position: 'top-end',
		icon: 'success',
		title: window.__FLASH_STATUS__,
		showConfirmButton: false,
		timer: 3500,
		timerProgressBar: true,
	});
}

// Confirm-delete handling (replaces window.confirm)
document.addEventListener('submit', async (event) => {
	const form = event.target;
	if (!(form instanceof HTMLFormElement)) return;

	if (!form.matches('[data-confirm="delete"]')) return;

	event.preventDefault();

	const result = await Swal.fire({
		title: 'Delete this item?',
		text: 'This action cannot be undone.',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Delete',
	});

	if (result.isConfirmed) {
		form.submit();
	}
});

// Product view-details modal (SweetAlert as modal)
document.addEventListener('click', async (event) => {
	const trigger = event.target.closest('[data-product-view]');
	if (!trigger) return;

	event.preventDefault();

	let product;
	try {
		product = JSON.parse(trigger.getAttribute('data-product-view'));
	} catch {
		product = null;
	}

	if (!product) {
		Swal.fire({
			icon: 'error',
			title: 'Unable to load details',
		});
		return;
	}

	const html = `
		<div class="text-left">
			<div class="space-y-3">
				${product.imageUrl ? `
					<div>
						<img src="${escapeHtml(product.imageUrl)}" alt="" class="w-full h-40 object-cover rounded-md border border-slate-200" />
					</div>
				` : ''}
				<div>
					<div class="text-xs font-semibold text-slate-500">Name</div>
					<div class="text-sm font-medium text-slate-900">${escapeHtml(product.name ?? '')}</div>
				</div>
				<div class="grid grid-cols-2 gap-3">
					<div>
						<div class="text-xs font-semibold text-slate-500">SKU</div>
						<div class="text-sm font-medium text-slate-900">${escapeHtml(product.sku ?? '')}</div>
					</div>
					<div>
						<div class="text-xs font-semibold text-slate-500">Price</div>
						<div class="text-sm font-medium text-slate-900">$${escapeHtml(product.price ?? '')}</div>
					</div>
				</div>
				<div>
					<div class="text-xs font-semibold text-slate-500">Description</div>
					<div class="text-sm text-slate-700 whitespace-pre-wrap">${escapeHtml(product.description || '—')}</div>
				</div>
			</div>
		</div>
	`;

	const result = await Swal.fire({
		title: 'Product details',
		html,
		showCancelButton: true,
		showConfirmButton: Boolean(product.editUrl),
		confirmButtonText: 'Edit',
		cancelButtonText: 'Close',
		focusConfirm: false,
	});

	if (result.isConfirmed && product.editUrl) {
		window.location.href = product.editUrl;
	}
});

function escapeHtml(value) {
	return String(value)
		.replaceAll('&', '&amp;')
		.replaceAll('<', '&lt;')
		.replaceAll('>', '&gt;')
		.replaceAll('"', '&quot;')
		.replaceAll("'", '&#039;');
}
