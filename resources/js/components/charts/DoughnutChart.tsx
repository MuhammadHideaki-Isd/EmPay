import React from 'react';
import { Doughnut } from 'react-chartjs-2';
import { ChartOptions, ChartData } from 'chart.js';
import { commonDoughnutOptions } from './ChartConfig';
import { ChartSkeleton } from './ChartSkeleton';
import { ChartEmptyState } from './ChartEmptyState';

interface DoughnutChartProps {
    data: ChartData<'doughnut'> | null;
    options?: ChartOptions<'doughnut'>;
    isLoading?: boolean;
    height?: number;
    emptyTitle?: string;
    emptyDescription?: string;
}

export function DoughnutChart({
    data,
    options = {},
    isLoading = false,
    height = 300,
    emptyTitle,
    emptyDescription
}: DoughnutChartProps) {
    if (isLoading) {
        return <ChartSkeleton height={height} />;
    }

    if (!data || !data.datasets || data.datasets.length === 0 || data.datasets.every(ds => ds.data.length === 0)) {
        return <ChartEmptyState height={height} title={emptyTitle} description={emptyDescription} />;
    }

    const mergedOptions = {
        ...commonDoughnutOptions,
        ...options,
        plugins: {
            ...commonDoughnutOptions.plugins,
            ...options.plugins,
        }
    };

    return (
        <div style={{ height: `${height}px`, width: '100%' }}>
            <Doughnut data={data} options={mergedOptions as any} />
        </div>
    );
}
