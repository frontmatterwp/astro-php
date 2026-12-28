<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5953 {
public static function f5953($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$l8 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l9 = 1;
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l10 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = ($l6 === 0);
if ($t4) { break 4; }
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l11 = unpack('V', $__astroCompiler_M, $t5)[1];
$l12 = (($l11 > $l6)) ? $l11 : $l6;
$l13 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l18 = unpack('P', $__astroCompiler_M, $t6)[1];
$l9 = 0;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l14 = $l1;
$l1 = ($l14 + $l6) & 0xFFFFFFFF;
$t7 = ($l1 <= $l4);
if ($t7) { break 1; }
break 8;
} while (false);
$l15 = ($l14 + $l8) & 0xFFFFFFFF;
$t8 = ($l15 >= $l4);
if ($t8) { break 2; }
$t9 = (($l3 + $l15) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (((__shru64($l18, (ord($__astroCompiler_M[$t9])))) & 1) === 0);
if ($t10) { continue 1; }
$l16 = ($l3 + $l14) & 0xFFFFFFFF;
$l15 = $l14 ^ 4294967295;
$l1 = $l11;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = ($l12 !== $l1);
if ($t11) { break 1; }
$l1 = $l13;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l1 === 4294967295);
if ($t12) { break 11; }
$t13 = ($l13 >= $l6);
if ($t13) { break 3; }
$l15 = ($l14 + $l1) & 0xFFFFFFFF;
$t14 = ($l15 >= $l4);
if ($t14) { break 2; }
$l15 = ($l16 + $l1) & 0xFFFFFFFF;
$l17 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t15 = $l17; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = $l15; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t15])) === (ord($__astroCompiler_M[$t16])));
if ($t17) { continue 1; }
break;
}
$l1 = ($l14 + $l10) & 0xFFFFFFFF;
continue 6;
} while (false);
C11779::f11779($l15, $l4, 1154036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l6, 1154020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = ((($l14 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t18) { break 2; }
do {
$t19 = (($l5 + $l1) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = (($l16 + $l1) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t19])) !== (ord($__astroCompiler_M[$t20])));
if ($t21) { break 1; }
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = (0 - $l15) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ($l14 + $l11) & 0xFFFFFFFF;
C11779::f11779((($l4 > $l1)) ? $l4 : $l1, $l4, 1154004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l15, $l4, 1153988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5945::f5945(($l7 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t22 = $l7 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l14 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l7 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('V', $__astroCompiler_M, $t23)[1];
break 4;
} while (false);
$t24 = ($l6 === 0);
if ($t24) { break 2; }
$l13 = ($l6 - $l10) & 0xFFFFFFFF;
$t25 = $l1 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l17 = unpack('V', $__astroCompiler_M, $t25)[1];
$l11 = (1 - $l17) & 0xFFFFFFFF;
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l18 = unpack('P', $__astroCompiler_M, $t26)[1];
$l9 = 0;
$l15 = 0;
$l1 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l16 = $l15;
$l14 = $l1;
$l1 = ($l14 + $l6) & 0xFFFFFFFF;
$t27 = ($l1 > $l4);
if ($t27) { break 7; }
do {
$l12 = ($l14 + $l8) & 0xFFFFFFFF;
$t28 = ($l12 >= $l4);
if ($t28) { break 1; }
$l15 = 0;
$t29 = (($l3 + $l12) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = (((__shru64($l18, (ord($__astroCompiler_M[$t29])))) & 1) === 0);
if ($t30) { continue 2; }
$l15 = ($l3 + $l14) & 0xFFFFFFFF;
$l12 = (($l17 > $l16)) ? $l17 : $l16;
$l1 = $l12;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t31 = ($l1 < $l6);
if ($t31) { break 1; }
$l1 = $l17;
break 3;
} while (false);
$t32 = ((($l14 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t32) { break 7; }
$t33 = (($l5 + $l1) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = (($l15 + $l1) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t33])) !== (ord($__astroCompiler_M[$t34])));
if ($t35) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t36 = ($l1 <= $l16);
if ($t36) { break 3; }
$t37 = ($l1 >= $l6);
if ($t37) { break 9; }
$l12 = ($l14 + $l1) & 0xFFFFFFFF;
$t38 = ($l12 >= $l4);
if ($t38) { break 2; }
do {
$t39 = (($l5 + $l1) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = (($l15 + $l1) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = ((ord($__astroCompiler_M[$t39])) !== (ord($__astroCompiler_M[$t40])));
if ($t41) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l15 = $l13;
$l1 = $l10;
break 4;
} while (false);
C11779::f11779($l12, $l4, 1154116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = ($l16 >= $l6);
if ($t42) { break 7; }
do {
$l12 = ($l14 + $l16) & 0xFFFFFFFF;
$t43 = ($l12 >= $l4);
if ($t43) { break 1; }
$l15 = $l13;
$l1 = $l10;
$t44 = (($l5 + $l16) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = (($l3 + $l12) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ((ord($__astroCompiler_M[$t44])) === (ord($__astroCompiler_M[$t45])));
if ($t46) { break 9; }
break 3;
} while (false);
C11779::f11779($l12, $l4, 1154148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l11 + $l1) & 0xFFFFFFFF;
$l15 = 0;
} while (false);
$l1 = ($l1 + $l14) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779($l12, $l4, 1154068);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l14 + $l12) & 0xFFFFFFFF;
C11779::f11779((($l4 > $l1)) ? $l4 : $l1, $l4, 1154084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l6, 1154100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l16, $l6, 1154132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1;
break 2;
} while (false);
$l14 = 0;
} while (false);
$t47 = $l0; $t48 = $l9; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 4; $t50 = $l14; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
