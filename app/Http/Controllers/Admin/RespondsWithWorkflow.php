<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Cms\WorkflowException;
use Closure;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/** Turns workflow results into redirects with a toast, or a "workflow" error for the editor. */
trait RespondsWithWorkflow
{
    protected function workflowStep(Closure $step, string $success, ?Closure $redirect = null): RedirectResponse
    {
        try {
            $result = $step();
        } catch (WorkflowException $e) {
            $message = $e->getMessage();
            if ($e->problems !== []) {
                $message .= "\n• ".implode("\n• ", $e->problems);
            }

            return back()->withErrors(['workflow' => $message]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $success]);

        return $redirect !== null ? $redirect($result) : back();
    }
}
