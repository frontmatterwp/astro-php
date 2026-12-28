<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10293 {
public static function f10293($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l5 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C7570::f7570($l3, unpack('g', $__astroCompiler_M, $t3)[1], unpack('g', $__astroCompiler_M, $t4)[1]);
$l6 = $t5;
break 2;
} while (false);
C10294::f10294(($l4 + 8) & 0xFFFFFFFF, $l1);
$t6 = $l4 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('g', $__astroCompiler_M, $t6)[1];
C10294::f10294($l4, $l2);
$l5 = 4294967295;
do {
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 1);
if ($t8) { break 1; }
break 2;
} while (false);
$t9 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (((unpack('V', $__astroCompiler_M, $t9)[1]) & 1) === 0);
if ($t10) { break 1; }
$l5 = 0;
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C7570::f7570($l3, $l7, unpack('g', $__astroCompiler_M, $t11)[1]);
$l6 = $t12;
} while (false);
$t13 = $l0 + 4; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
__stb($__astroCompiler_M, $t13, pack('g', $t14));
$t15 = $l0; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
