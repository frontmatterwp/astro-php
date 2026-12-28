<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6029 {
public static function f6029($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 >= ($l1 >> (1 & 31)));
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l2;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } else { break 3; }
} while (false);
C5974::f5974($l0);
$t5 = 0 + 1154780; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = 0 + 1154772; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
return;
} while (false);
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
C5974::f5974($l0);
$t13 = $l0 + 8; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 8589934591; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
return;
} while (false);
C6030::f6030($l0, ($l2 + 1) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
