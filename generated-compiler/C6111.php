<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6111 {
public static function f6111($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 1;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 4; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 29; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = ord($__astroCompiler_M[$t3]);
break 3;
} while (false);
$l1 = 1;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 64; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) > 1);
if ($t6) { break 2; }
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 2; }
$t9 = $l0 + 67; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l1 = ord($__astroCompiler_M[$t9]);
break 2;
} while (false);
$l1 = 1;
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 98; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ord($__astroCompiler_M[$t11]);
if ($t12) { break 1; }
$t13 = $l0 + 97; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l1 = ord($__astroCompiler_M[$t13]);
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
