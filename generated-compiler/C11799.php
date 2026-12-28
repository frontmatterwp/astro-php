<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11799 {
public static function f11799($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l3 & 402653184) === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
$t2 = (($l3 & 268435456) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 14; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l4 = (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8));
$t4 = $l4;
if ($t4) { break 2; }
$l2 = 0;
break 3;
} while (false);
do {
$t5 = ($l2 < 16);
if ($t5) { break 1; }
$t6 = C11791::f11791($l1, $l2);
$l5 = $t6;
break 5;
} while (false);
do {
$t7 = $l2;
if ($t7) { break 1; }
$l5 = 0;
break 5;
} while (false);
$l6 = $l2 & 3;
$l7 = 0;
$l5 = 0;
do {
$t8 = ($l2 < 4);
if ($t8) { break 1; }
$l4 = $l2 & 12;
$l5 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t9 = $l8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (($l8 + 1) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (($l8 + 2) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (($l8 + 3) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l5 = ((((((($l5 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t12])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t13 = ($l4 !== $l7);
if ($t13) { continue 1; }
break;
}
$t14 = ($l6 === 0);
if ($t14) { break 5; }
} while (false);
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = $l8; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l5 = ($l5 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t15])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t16 = $l6;
if ($t16) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l1;
$l6 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l8;
$t17 = ($l5 === $l7);
if ($t17) { break 3; }
do {
do {
$t18 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l8 = __s8_32(ord($__astroCompiler_M[$t18]));
$t19 = (__s32($l8) <= __s32(4294967295));
if ($t19) { break 1; }
$l8 = ($l5 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t20 = ($l8 >= 4294967264);
if ($t20) { break 1; }
$l8 = ($l5 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = ($l5 + ((($l8 > 4294967279)) ? 4 : 3)) & 0xFFFFFFFF;
} while (false);
$l2 = ((($l8 - $l5) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t21 = $l6;
if ($t21) { continue 1; }
break;
}
} while (false);
$l6 = 0;
} while (false);
$l5 = ($l4 - $l6) & 0xFFFFFFFF;
} while (false);
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$l8 = (ord($__astroCompiler_M[$t22]) | (ord($__astroCompiler_M[$t22 + 1]) << 8));
$t23 = ($l5 >= $l8);
if ($t23) { break 1; }
$l9 = ($l8 - $l5) & 0xFFFFFFFF;
$l4 = 0;
do {
do {
do {
$t24 = ($l3 >> (29 & 31)) & 3;
if ($t24 === 0) { break 3; } elseif ($t24 === 1) { break 1; } elseif ($t24 === 2) { break 2; } elseif ($t24 === 3) { break 3; } else { break 3; }
} while (false);
$l4 = $l9;
break 2;
} while (false);
$l4 = ($l9 & 65534) >> (1 & 31);
} while (false);
$l6 = $l3 & 2097151;
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
do {
$l7 = $l4 & 65535;
$t27 = ($l7 === 0);
if ($t27) { break 1; }
$t28 = $l10 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$l5 = 0;
$l0 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t29 = (__indirect($l3, 'I32,I32->I32'))($l8, $l6);
$t30 = $t29;
if ($t30) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t31 = (($l5 & 65535) < $l7);
if ($t31) { continue 1; }
break;
}
} while (false);
do {
$t32 = $l10 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = (__indirect(unpack('V', $__astroCompiler_M, $t32)[1], 'I32,I32,I32->I32'))($l8, $l1, $l2);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t35 = (($l9 & 65535) !== ($l4 & 65535));
if ($t35) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t36 = $l10 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l2 = unpack('V', $__astroCompiler_M, $t36)[1];
$l5 = 0;
$l7 = (($l9 - $l4) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t37 = (__indirect($l2, 'I32,I32->I32'))($l8, $l6);
$l0 = $t37;
$t38 = $l0;
if ($t38) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t39 = (($l5 & 65535) >= $l7);
if ($t39) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = (unpack('V', $__astroCompiler_M, $t41)[1]) + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = (__indirect(unpack('V', $__astroCompiler_M, $t42)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t40)[1], $l1, $l2);
$l0 = $t43;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
