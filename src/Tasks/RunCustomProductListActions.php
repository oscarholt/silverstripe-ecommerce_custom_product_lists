<?php

namespace Sunnysideup\EcommerceCustomProductLists\Tasks;

use SilverStripe\ORM\DB;
use SilverStripe\PolyExecution\PolyCommand;
use SilverStripe\PolyExecution\PolyOutput;
use Sunnysideup\EcommerceCustomProductLists\Model\CustomProductListAction;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;

class RunCustomProductListActions extends PolyCommand
{
    protected string $title = 'Run Custom Product List actions.';

    protected static string $description = 'Goes throught all the product custom lists actions and, if they are current, runs them.';

    protected bool $verbose = true;

    protected static string $commandName = 'run-custom-product-list-actions';

    public function setVerbose(bool $b)
    {
        $this->verbose = $b;

        return $this;
    }

    protected array $messages = [];

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        if ($input->getOption('quiet')) {
            $this->setVerbose(false);
        }

        $lists = [
            'Start Actions' => CustomProductListAction::get_current_actions_to_start(),
            'End Actions' => CustomProductListAction::get_current_actions_to_end(),
        ];
        foreach ($lists as $title => $list) {
            $this->outputMessage($output, $title);
            foreach ($list as $runner) {
                $messages = $runner->doRunNow();
                foreach ($messages as $message) {
                    $this->outputMessage($output, '    ' . $message);
                }
            }
        }

        return Command::SUCCESS;
    }

    protected function outputMessage(PolyOutput $output, string $message): void
    {
        if ($this->verbose) {
            $output->writeln($message);
            DB::alteration_message($message);
        } else {
            $this->messages[] = $message;
        }
    }

    protected function getOptions(): array
    {
        return [
            new InputOption(
                'quiet',
                'q',
                InputOption::VALUE_NONE,
                'Suppress console output and only collect messages.'
            ),
        ];
    }
}
