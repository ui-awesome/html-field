# AI assistance

The [`ui-awesome-html-field` skill](../skills/ui-awesome-html-field/SKILL.md) helps you bind a PHP form model to a
control, trace theme and model overrides, and check the rendered label, hint and validation errors. The application
supplies the model and runs validation. The skill does not require a Yii application.

## Install in an application

### Composer installation

Run the following from the application root when its lockfile already includes `ui-awesome/html-field`.

```bash
composer install
```

Check whether the installed revision includes `skills/ui-awesome-html-field/SKILL.md`. Installing the PHP library alone
does not register a client skill. For synchronization, follow the
[Composer setup guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md#composer-installation)
for `llm/skills` 1.15.0 in the application. Choose one source for this skill.

- **Installed package.** If the installed package ships the bundle, explicitly trust `ui-awesome/html-field` in
  `dependencies.composer.trusted` in `skills.json`. Look for `extra.skills.source` set to `skills` in the package
  manifest. A revision without that declaration needs plugin discovery enabled or an explicit source.
- **Local checkout.** For an unpublished bundle, review the directory and register it by absolute path. This command
  trusts that source. The application's lockfile does not pin its contents.

  ```bash
  composer skills:add /absolute/path/to/html-field/skills --skill=ui-awesome-html-field
  ```

With `auto-sync` enabled, subsequent Composer installs and updates refresh the configured client directories. For manual
synchronization or after changing the local source, run `composer skills:update`. Check the donor, destination and
synchronization status with `composer skills:show`.

### Optional npx installation

As an alternative, use a reviewed checkout that contains the bundle. From the application root, list the available
skills first. Select only the clients you use.

```bash
npx skills@1.7.2 add /absolute/path/to/html-field --list
npx skills@1.7.2 add /absolute/path/to/html-field --skill ui-awesome-html-field --agent codex claude-code opencode
```

Keep the installation local to the project. Refresh copied bundles after an update and check that links still resolve.

## Verify discovery and activation

In this checkout, the two client paths below link to the same editable directory, `skills/ui-awesome-html-field/`. In a
consuming application, check that the complete bundle is available at the appropriate project path. If installing
manually, copy or link the whole directory, including `agents/openai.yaml`.

| Client      | Project path                           | Explicit activation                                |
| ----------- | -------------------------------------- | -------------------------------------------------- |
| Claude Code | `.claude/skills/ui-awesome-html-field` | `/ui-awesome-html-field`                           |
| Codex       | `.agents/skills/ui-awesome-html-field` | `$ui-awesome-html-field`                           |
| OpenCode    | `.agents/skills/ui-awesome-html-field` | Ask the skill tool to load `ui-awesome-html-field` |

Start a fresh session at the project root. Check that the client lists the project copy, then invoke the skill. Confirm
the client loaded the intended `SKILL.md` and run the generated PHP against the installed library. A listing alone only
confirms discovery.

## Example prompts

### Render an email field

```text
$ui-awesome-html-field
Bind an email control to a ContactForm email property. Include a hint and an error containing < and &.
Render twice and check that the label targets the input, the hint ID occurs once in aria-describedby
and the error is encoded once.
```

### Diagnose an invalid configuration

```text
My form model sets rows to 5 for a biography property. Show why the default text input fails at render time.
Use the textarea control and verify that selecting it before or after binding gives the same HTML.
```

### Preserve an option value

```text
Use ui-awesome/html-field to bind a checkbox whose option value is "yes" to a matching model value.
Derive a field with value(null). Verify that only the original is checked and both keep value="yes".
```

For an automatic selection check, try a field task without naming the skill. Compare it with an unrelated task, such as
explaining a database index. Record whether the client loaded the skill separately from the test result.

[Back to documentation](../README.md#documentation)
