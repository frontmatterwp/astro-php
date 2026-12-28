<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3336 {
public static function f3336($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = ((((($l3 ^ $l4) ^ $l5) + (__rotl32($l1, 5))) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t4)[1])) & 0xFFFFFFFF;
$l7 = __rotl32($l6, 30);
$t5 = $l0 + 12; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = __rotl32($l4, 30);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ((((($l5 + ($l3 ^ ($l1 ^ $l4))) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF) + (__rotl32($l6, 5))) & 0xFFFFFFFF;
$t8 = $l0 + 8; $t9 = __rotl32($l5, 30); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = __rotl32($l1, 30);
$l3 = ((((($l3 + (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF) + (($l4 ^ $l1) ^ $l6)) & 0xFFFFFFFF) + (__rotl32($l5, 5))) & 0xFFFFFFFF;
$t11 = $l0 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0; $t15 = ((((((unpack('V', $__astroCompiler_M, $t13)[1]) + $l4) & 0xFFFFFFFF) + (($l7 ^ $l1) ^ $l5)) & 0xFFFFFFFF) + (__rotl32($l3, 5))) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
