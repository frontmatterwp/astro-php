<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4500 {
public static function f4500($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = __s8_32(ord($__astroCompiler_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C3791::f3791(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t5;
$t6 = ($l3 === 4294967295);
if ($t6) { break 3; }
$t7 = C4508::f4508($l3);
$t8 = $t7;
if ($t8) { break 2; }
break 4;
} while (false);
$t9 = C4509::f4509($l3);
$t10 = ($t9 === 0);
if ($t10) { break 3; }
} while (false);
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t11 = $l0 + 48; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = ($l2 - (unpack('V', $__astroCompiler_M, $t11)[1])) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = C3776::f3776($l0);
$t13 = C3791::f3791($l3);
$l1 = $t13;
$t14 = ($l1 === 4294967295);
if ($t14) { break 2; }
$t15 = C4508::f4508($l1);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
} while (false);
$t17 = $l0 + 56; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 48; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4510::f4510($l2, ((unpack('V', $__astroCompiler_M, $t17)[1]) - (unpack('V', $__astroCompiler_M, $t18)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t19);
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 56; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
C11809::f11809(1116844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
