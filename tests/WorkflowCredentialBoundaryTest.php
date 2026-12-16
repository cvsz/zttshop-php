<?php

namespace Test;

use PHPUnit\\Framework\\TestCase;

class WorkflowCredentialBoundaryTest extends TestCase
{
    public function test_pr_controlled_reviewer_credential_automation_is_absent(): void
    {
        $root = dirname(__DIR__);
        $removedPaths = [
            '.github/workflows/automated-audit-review-approve.yml',
            '.github/workflows/auto-fix-open-prs.yml',
            '.github/scripts/post-review-comment.sh',
        ];

        foreach ($removedPaths as $path) {
            $this->assertFileDoesNotExist($root . '/' . $path, $path . ' must remain retired');
        }

        $workflowFiles = glob($root . '/.github/workflows/*.{yml,yaml}', GLOB_BRACE);
        $this->assertNotFalse($workflowFiles);

        foreach ($workflowFiles as $workflowFile) {
            $contents = file_get_contents($workflowFile);
            $this->assertNotFalse($contents);

            foreach (['POLIEDBC_PAT', 'GPG_SIGNING_KEY', 'GPG_PASSPHRASE'] as $secretName) {
                $this->assertStringNotContainsString($secretName, $contents, basename($workflowFile));
            }

            $this->assertDoesNotMatchRegularExpression(
                '/^\\s*(?:pull-requests|issues):\\s*write\\s*$/m',
                $contents,
                basename($workflowFile)
            );
            $this->assertStringNotContainsString('gh pr review', $contents, basename($workflowFile));
            $this->assertStringNotContainsString('gh pr approve', $contents, basename($workflowFile));
        }
    }
}
