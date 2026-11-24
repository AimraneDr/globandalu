import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useMoney() {
    const page = usePage();

    const currency = computed(
        () =>
            (page.props as unknown as { store?: { currency?: string } }).store
                ?.currency ?? 'USD',
    );

    function format(minorUnits: number): string {
        const formatter = new Intl.NumberFormat(undefined, {
            style: 'currency',
            currency: currency.value,
        });
        const digits = formatter.resolvedOptions().maximumFractionDigits ?? 2;

        return formatter.format(minorUnits / 10 ** digits);
    }

    return { currency, format };
}