<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7007 {
public static function f7007($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 < (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
break 2;
} while (false);
do {
do {
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l3 + 4294967286) & 0xFFFFFFFF;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 4; } elseif ($t5 === 2) { break 4; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$t6 = ((($l3 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t6) { break 2; }
break 3;
} while (false);
$l3 = 13;
$t7 = C7010::f7010($l1);
$t8 = ($t7 !== 10);
if ($t8) { break 1; }
$t9 = C7010::f7010($l1);
$t10 = ($t9 !== 10);
if ($t10) { break 2; }
C6998::f6998($l1);
$l3 = 10;
} while (false);
C6998::f6998($l1);
$l2 = 1;
} while (false);
$t11 = $l0 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
