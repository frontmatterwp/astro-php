<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6270 {
public static function f6270($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0 + 92; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 92; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = $l0 + 93; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 93; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t3])) !== (ord($__astroCompiler_M[$t4])));
if ($t5) { break 1; }
$t6 = $l0 + 94; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 94; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t6])) !== (ord($__astroCompiler_M[$t7])));
if ($t8) { break 1; }
$t9 = $l1 + 95; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 95; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t9])) !== (ord($__astroCompiler_M[$t10])));
if ($t11) { break 1; }
$t12 = $l1 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
do {
do {
$t13 = $l0 + 40; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = ($l3 === 0);
if ($t15) { break 1; }
$t16 = C6148::f6148(($l0 + 40) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t17 = $t16;
if ($t17) { break 2; }
break 3;
} while (false);
$t18 = $l4 | $l3;
if ($t18) { break 2; }
} while (false);
$t19 = C6271::f6271(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = C6272::f6272(($l0 + 68) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$l2 = $t21;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
