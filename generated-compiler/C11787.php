<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11787 {
public static function f11787($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($l1 & 63);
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l6;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l1 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === 768);
if ($t2) { break 7; }
$l8 = ($l0 + $l1) & 0xFFFFFFFF;
$t3 = (($l8 + 8) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = __add64((__mul64($l3, 10)), (ord($__astroCompiler_M[$t3])));
$t4 = (((int)(((__shru64($l3, $l2)) === 0))) === 0);
if ($t4) { break 3; }
$t5 = ($l7 === $l1);
if ($t5) { break 2; }
$t6 = (($l8 + 9) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l3 = __add64((__mul64($l3, 10)), (ord($__astroCompiler_M[$t6])));
$t7 = ((__shru64($l3, $l2)) !== 0);
if ($t7) { break 5; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t8 = ($l6 !== $l1);
if ($t8) { continue 1; }
break;
}
} while (false);
$t9 = ($l3 === 0);
if ($t9) { break 8; }
$t10 = ((__shru64($l3, $l2)) === 0);
if ($t10) { break 2; }
$l7 = $l6;
break 4;
} while (false);
$l7 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l7 = $l6;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l3 = __mul64($l3, 10);
$t11 = ((__shru64($l3, $l2)) === 0);
if ($t11) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = ((((unpack('V', $__astroCompiler_M, $t12)[1]) - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t13 = $l0 + 4; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$t15 = (__s32($l1) < __s32(4294965249));
if ($t15) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = (-1 << ($l2 & 63)) ^ -1;
$l8 = 0;
do {
$t16 = ($l6 <= $l7);
if ($t16) { break 1; }
$l1 = 0;
$l8 = (768 - $l7) & 0xFFFFFFFF;
$l10 = (($l8 > 768)) ? 0 : $l8;
$l11 = ($l7 - $l6) & 0xFFFFFFFF;
$l12 = ($l9 + $l7) & 0xFFFFFFFF;
$l8 = ($l6 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l10 === $l1);
if ($t17) { break 6; }
$t18 = (($l12 + $l1) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l5 = ord($__astroCompiler_M[$t18]);
$t19 = (($l9 + $l1) & 0xFFFFFFFF); $t20 = __shru64($l3, $l2); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$l3 = __add64($l5, (__mul64(($l3 & $l4), 10)));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t21 = ($l11 + $l1) & 0xFFFFFFFF;
if ($t21) { continue 1; }
break;
}
} while (false);
$t22 = ($l3 === 0);
if ($t22) { break 5; }
break 2;
} while (false);
$t23 = $l0 + 776; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
break 5;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l3;
$l3 = __mul64(($l5 & $l4), 10);
$l1 = ((__shru64($l5, $l2)) & 0xFFFFFFFF);
do {
do {
$t27 = ($l8 < 768);
if ($t27) { break 1; }
$t28 = (($l1 & 255) === 0);
if ($t28) { break 2; }
$t29 = $l0 + 776; $t30 = 1; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
break 2;
} while (false);
$t31 = (($l9 + $l8) & 0xFFFFFFFF); $t32 = $l1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$t33 = ($l3 === 0);
if ($t33) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(768, 768, 1258064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(($l7 + $l1) & 0xFFFFFFFF, 768, 1258080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l0; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = ($l8 === 0);
if ($t36) { break 1; }
$l1 = ($l8 + 7) & 0xFFFFFFFF;
$l8 = (int)(($l8 > 768));
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t37 = $l8;
if ($t37) { break 2; }
$t38 = (($l0 + $l1) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ord($__astroCompiler_M[$t38]);
if ($t39) { break 3; }
$t40 = $l0; $t41 = ($l1 + 4294967288) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t42 = ($l1 === 7);
if ($t42) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(($l1 + 4294967288) & 0xFFFFFFFF, 768, 1258032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
