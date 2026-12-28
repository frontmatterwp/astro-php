<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6143 {
public static function f6143($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 12; $t5 = ($l2 + (unpack('V', $__astroCompiler_M, $t3)[1])) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l3 = 1;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t6 = C6144::f6144(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t6;
$t7 = ($l0 === 92);
if ($t7) { break 1; }
$t8 = ($l0 !== 4294967295);
if ($t8) { continue 2; }
break 3;
} while (false);
$t9 = C6144::f6144(($l1 + 8) & 0xFFFFFFFF);
$t10 = ($t9 !== 117);
if ($t10) { continue 1; }
do {
do {
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$l0 = ((unpack('V', $__astroCompiler_M, $t11)[1]) - $l2) & 0xFFFFFFFF;
$t13 = ($l0 > 4);
if ($t13) { break 1; }
$t14 = ($l0 === 4);
if ($t14) { break 2; }
break 5;
} while (false);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = (__s32((__s8_32(ord($__astroCompiler_M[$t15])))) <= __s32(4294967231));
if ($t16) { break 4; }
} while (false);
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = (int)(((ord($__astroCompiler_M[$t17])) === 43));
$l0 = ($l4) ? 3 : 4;
$l2 = ($l2 + $l4) & 0xFFFFFFFF;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l0 === 0);
if ($t18) { break 2; }
$t19 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l4 = ord($__astroCompiler_M[$t19]);
$l4 = (($l4 > 57)) ? ((((($l4 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l4 + 4294967248) & 0xFFFFFFFF);
$t20 = ($l4 > 15);
if ($t20) { continue 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l5 = $l4 | (($l5 << (4 & 31)) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = (($l5 & 4294965248) !== 55296);
if ($t21) { continue 1; }
break;
}
$l3 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
C11805::f11805($l2, $l0, 0, 4, 1160664);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
