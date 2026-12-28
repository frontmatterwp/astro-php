<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5169 {
public static function f5169($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 402; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$l4 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
$t2 = C5162::f5162();
$l5 = $t2;
$t3 = $l5 + 402; $t4 = 0; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l5 + 264; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
C5173::f5173(($l2 + 8) & 0xFFFFFFFF, $l1, $l5);
$t7 = $l5 + 402; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$l6 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
do {
$t8 = ($l6 > 11);
if ($t8) { break 1; }
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
C5174::f5174(((($l3 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF, ($l4 - $l6) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, $l7);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
C5163::f5163($l2, $l5, $l1);
$t11 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 44; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 40; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l2 + 8) & 0xFFFFFFFF, 40);
$t16 = $l0 + 48; $t17 = $l8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11770::f11770(0, $l7, 12, 1143576);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
