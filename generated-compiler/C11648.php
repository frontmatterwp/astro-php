<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11648 {
public static function f11648($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$t0 = __import_wasi_snapshot_preview1_environ_sizes_get($l0, $l1);
return $t0 & 65535;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
