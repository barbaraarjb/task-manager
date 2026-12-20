import type { Task } from '@/types';

export const statusLabels: Record<Task['status'], string> = {
    pending: 'Pendente',
    in_progress: 'Em andamento',
    completed: 'Concluída',
};

export const priorityLabels: Record<Task['priority'], string> = {
    low: 'Baixa',
    medium: 'Média',
    high: 'Alta',
};

export const formatDate = (date: string): string =>
    date.split('-').reverse().join('/');

export const formatDateTime = (date: string): string =>
    new Date(date).toLocaleString('pt-BR', {
        dateStyle: 'short',
        timeStyle: 'short',
    });
