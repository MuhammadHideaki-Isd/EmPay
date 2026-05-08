import React from 'react';
import { Line } from 'react-chartjs-2';
import { ChartOptions, ChartData } from 'chart.js';
import { commonChartOptions } from './ChartConfig';
import { ChartSkeleton } from './ChartSkeleton';
import { ChartEmptyState } from './ChartEmptyState';

interface LineChartProps {
    data: ChartData<'line'> | null;
    options?: ChartOptions<'line'>;
    isLoading?: boolean;
    height?: number;
    emptyTitle?: string;
    emptyDescription?: string;
}

export function LineChart({
    data,
    options = {},
    isLoading = false,
    height = 300,
    emptyTitle,
    emptyDescription
}: LineChartProps) {
    if (isLoading) {
        return <ChartSkeleton height={height} />;
    }

    if (!data || !data.datasets || data.datasets.length === 0 || data.datasets.every(ds => ds.data.length === 0)) {
        return <ChartEmptyState height={height} title={emptyTitle} description={emptyDescription} />;
    }

    const mergedOptions = {
        ...commonChartOptions,
        ...options,
        plugins: {
            ...commonChartOptions.plugins,
            ...options.plugins,
        },
        scales: {
            ...commonChartOptions.scales,
            ...options.scales,
        }
    };

    return (
        <div style={{ height: `${height}px`, width: '100%' }}>
            <Line data={data} options={mergedOptions as any} />
        </div>
    );
}
