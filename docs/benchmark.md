# Benchmark

On 30 December 2026 we measured version `0.3.0` of the field package on one desktop. The results describe these inputs
on this machine. They are not a comparison with other libraries.

There is no comparison with version `0.2.0`. `0.3.0` is a rewrite: a field renders the typed data of `ui-awesome/model`
and takes its look from `ui-awesome/theme`, so the old version has no code that these cases can call.

## Results

All 3 cases of the suite ran. Time is the mode of ten iterations in [PHPBench](https://github.com/phpbench/phpbench), in
**microseconds** for the whole case. Its relative standard deviation was between 2.1% and 2.9% in this run, and it
varies by several percent between runs on a desktop, so a small difference between two runs means nothing. The
repository has no suite that counts instructions.

| Case         | Inputs | Time (µs) |
| ------------ | -----: | --------: |
| `form`       |     20 |     519.5 |
| `themedForm` |     20 |     684.3 |
| `themedText` |      1 |      24.9 |

## What the cases do

The "Inputs" column is the number of fields rendered in the case. The data of the fields is built from literals before
the measurement, without a mapper or a form object.

- `form` renders a sign-up form of 20 fields: text fields with and without hints and errors, number, date, checkbox and
  select fields, a radio list and a text area.
- `themedForm` renders the same form with a theme that answers for every part of a field.
- `themedText` renders one text field with that theme.

The [testing guide](testing.md#benchmarks-phpbench) has the command to run the suite.

## Software

| Component   | Version                                                            |
| ----------- | ------------------------------------------------------------------ |
| PHP         | `8.6.0` (CLI, NTS), OPcache enabled in shared memory, JIT disabled |
| HTML        | `0.8.0`                                                            |
| HTML core   | `0.10.0`                                                           |
| HTML helper | `0.9.0`                                                            |
| Model       | `0.3.0`                                                            |
| Theme       | `0.1.0`                                                            |
| PHPBench    | `1.7.1`                                                            |
| Kernel      | Linux `7.3`                                                        |
| CPU         | AMD Ryzen 5 5600X, 6 cores                                         |

PHPBench uses the configuration of the repository (`phpbench.json`).

## How the version was measured

The numbers come from the working tree of the release, with the working trees of the packages above. Before it measures,
the suite checks that the themed form has its 20 fields.

```bash
vendor/bin/phpbench run --report=aggregate --iterations=10
```

Ten iterations are also what the benchmark class declares, each with 200 revolutions after one warm-up.

## Measurement limits

- One machine and one PHP version. Times depend on the PHP build, the machine and its load, so other systems give other
  numbers.
- The fields are measured alone. Mapping the input, validating it and rendering the rest of the page are not included.
- Memory was not measured: the peak that PHPBench reports is mostly its own.
- JIT was disabled. With JIT enabled the numbers would differ.

[Back to documentation](../README.md#documentation)
