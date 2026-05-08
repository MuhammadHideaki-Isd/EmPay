import React from 'react';
import { BarChart3 } from 'lucide-react';

export function ChartEmptyState({ 
    title = 'No Data Available', 
    description = 'There is no data to display for this chart.',
    height = 300 
}: { 
    title?: string;
    description?: string;
    height?: number;
}) {
    return (
        <div 
            className="flex w-full flex-col items-center justify-center rounded-lg border border-dashed border-border bg-background p-8 text-center" 
            style={{ height: `${height}px` }}
        >
            <div className="mb-4 rounded-full bg-muted p-3">
                <BarChart3 className="h-6 w-6 text-muted-foreground" />
            </div>
            <h3 className="text-sm font-medium text-foreground">{title}</h3>
            <p className="mt-1 text-sm text-muted-foreground max-w-xs">{description}</p>
        </div>
    );
}
