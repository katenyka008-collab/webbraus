export const formatDateTime = (value: string | null | undefined): string => {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('uk-UA', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(value));
};

export const formatDate = (value: string | null | undefined): string => {
    if (!value) {
        return '—';
    }

    return new Intl.DateTimeFormat('uk-UA', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    }).format(new Date(value));
};
