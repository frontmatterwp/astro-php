<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11790 {
public static function f11790($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$l8 = 45;
break 2;
} while (false);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$l1 = $l7 & 2097152;
$l8 = ($l1) ? 43 : 4294967295;
$l6 = (($l1 >> (21 & 31)) + $l5) & 0xFFFFFFFF;
} while (false);
do {
do {
$t3 = $l7 & 8388608;
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
do {
$t4 = ($l3 < 16);
if ($t4) { break 1; }
$t5 = C11791::f11791($l2, $l3);
$l1 = $t5;
break 2;
} while (false);
do {
$t6 = $l3;
if ($t6) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l9 = $l3 & 3;
$l10 = 0;
$l1 = 0;
do {
$t7 = ($l3 < 4);
if ($t7) { break 1; }
$l11 = $l3 & 12;
$l10 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
$t8 = $l12; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (($l12 + 1) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (($l12 + 2) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (($l12 + 3) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t8])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$t12 = ($l11 !== $l10);
if ($t12) { continue 1; }
break;
}
$t13 = ($l9 === 0);
if ($t13) { break 2; }
} while (false);
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = $l12; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t15 = $l9;
if ($t15) { continue 1; }
break;
}
} while (false);
$l6 = ($l1 + $l6) & 0xFFFFFFFF;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$l12 = (ord($__astroCompiler_M[$t16]) | (ord($__astroCompiler_M[$t16 + 1]) << 8));
$t17 = ($l6 >= $l12);
if ($t17) { break 1; }
$t18 = $l7 & 16777216;
if ($t18) { break 5; }
$l13 = ($l12 - $l6) & 0xFFFFFFFF;
$l6 = 0;
$t19 = ($l7 >> (29 & 31)) & 3;
if ($t19 === 0) { break 4; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 2; } else { break 4; }
} while (false);
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l12 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = C11792::f11792($l1, $l12, $l8, $l2, $l3);
$t23 = ($t22 === 0);
if ($t23) { break 8; }
$s0 = 1;
return $s0;
} while (false);
$l6 = $l13;
break 2;
} while (false);
$l6 = ($l13 & 65534) >> (1 & 31);
} while (false);
$l9 = $l7 & 2097151;
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l12 = unpack('V', $__astroCompiler_M, $t25)[1];
$l10 = $l6 & 65535;
$t26 = ($l10 === 0);
if ($t26) { break 2; }
$t27 = $l11 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l0 = unpack('V', $__astroCompiler_M, $t27)[1];
$l1 = 0;
$l7 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t28 = (__indirect($l0, 'I32,I32->I32'))($l12, $l9);
$t29 = $t28;
if ($t29) { break 7; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = (($l1 & 65535) >= $l10);
if ($t30) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l14 = unpack('P', $__astroCompiler_M, $t31)[1];
$t32 = $l0 + 8; $t33 = ((($l14 & 0xFFFFFFFF)) & 2682257408) | 536870960; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = 1;
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l0 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l11 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = C11792::f11792($l9, $l11, $l8, $l2, $l3);
$t37 = $t36;
if ($t37) { break 5; }
$t38 = ($l12 === ($l6 & 65535));
if ($t38) { break 3; }
$t39 = $l11 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l10 = unpack('V', $__astroCompiler_M, $t39)[1];
$l1 = 0;
$l12 = (($l12 - $l6) & 0xFFFFFFFF) & 65535;
break 2;
} while (false);
$l7 = 1;
$t40 = C11792::f11792($l12, $l11, $l8, $l2, $l3);
$t41 = $t40;
if ($t41) { break 4; }
$t42 = $l11 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = (__indirect(unpack('V', $__astroCompiler_M, $t42)[1], 'I32,I32,I32->I32'))($l12, $l4, $l5);
$t44 = $t43;
if ($t44) { break 4; }
do {
$t45 = (($l13 & 65535) !== ($l6 & 65535));
if ($t45) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t46 = $l11 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l10 = unpack('V', $__astroCompiler_M, $t46)[1];
$l1 = 0;
$l0 = (($l13 - $l6) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t47 = (__indirect($l10, 'I32,I32->I32'))($l12, $l9);
$l7 = $t47;
$t48 = $l7;
if ($t48) { break 5; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t49 = (($l1 & 65535) < $l0);
if ($t49) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t50 = (__indirect($l10, 'I32,I32->I32'))($l9, 48);
$t51 = $t50;
if ($t51) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t52 = (($l1 & 65535) >= $l12);
if ($t52) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t53 = $l11 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = (__indirect(unpack('V', $__astroCompiler_M, $t53)[1], 'I32,I32,I32->I32'))($l9, $l4, $l5);
$t55 = $t54;
if ($t55) { break 2; }
$t56 = $l0 + 8; $t57 = $l14; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$s0 = 0;
return $s0;
} while (false);
$t58 = $l12 + 12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = (__indirect(unpack('V', $__astroCompiler_M, $t58)[1], 'I32,I32,I32->I32'))($l1, $l4, $l5);
$l7 = $t59;
} while (false);
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
