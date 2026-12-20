import { usePage } from "@inertiajs/react";

export interface DemoProps {
    adminEmail: string;
    customerEmail: string;
    password: string;
}

/** Shown on every page while DEMO_MODE is on, so nobody mistakes the demo for a real business. */
export default function DemoBanner() {
    const { demo } = usePage<{ demo: DemoProps | null }>().props;

    if (!demo) return null;

    return (
        <div
            role="note"
            className="bg-amber-100 border-b border-amber-300 px-4 py-2 text-center text-sm text-amber-900"
        >
            <strong>Portfolio demo.</strong> Bubbly Pups is a fictional business. No real bookings
            are taken, nothing is sent, and the data resets every night.
        </div>
    );
}

/** The demo account for one login page, with a button that fills the form. */
export function DemoCredentials({
    email,
    onUse,
}: {
    email: string;
    onUse: (email: string, password: string) => void;
}) {
    const { demo } = usePage<{ demo: DemoProps | null }>().props;

    if (!demo) return null;

    return (
        <div className="mb-5 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <p className="font-medium">Demo account</p>
            <p className="mt-1">
                {email} / {demo.password}
            </p>
            <button
                type="button"
                onClick={() => onUse(email, demo.password)}
                className="mt-2 font-medium underline underline-offset-2"
            >
                Fill in the demo login
            </button>
        </div>
    );
}
