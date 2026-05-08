import React from 'react';

export function ChartSkeleton({ height = 300 }: { height?: number }) {
    return (
        <div 
            className="flex w-full items-center justify-center rounded-lg border border-border bg-muted/20 animate-pulse" 
            style={{ height: `${height}px` }}
        >
            <div className="flex flex-col items-center gap-2">
                <div className="h-4 w-32 rounded bg-muted"></div>
                <div className="h-4 w-48 rounded bg-muted"></div>
            </div>
        </div>
    );
}
