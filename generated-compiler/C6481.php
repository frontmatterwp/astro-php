<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6481 {
public static function f6481($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 32; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = $l0 + 33; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 33; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t3])) !== (ord($__astroCompiler_M[$t4])));
if ($t5) { break 1; }
$t6 = C6282::f6282(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = C6467::f6467(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = C6280::f6280(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = C6455::f6455(($l0 + 20) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = $l0 + 34; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 34; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t14])) !== (ord($__astroCompiler_M[$t15])));
if ($t16) { break 1; }
$t17 = $l0 + 35; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 35; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l2 = (int)(((ord($__astroCompiler_M[$t17])) === (ord($__astroCompiler_M[$t18]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
