<?php
namespace AstroPHP\Internal\Generated;
final class C1625 {
public static function f1625($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
$l6 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l15 = __mul64($l4, (($l7 >> (3 & 31))));
$t1 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$l9 = ($l8 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = ($l9 < $l8);
if ($t3) { break 1; }
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l10 = unpack('V', $__astroPHP_M, $t4)[1];
do {
$t5 = ($l2 !== 1);
if ($t5) { break 1; }
$l9 = $l9;
break 4;
} while (false);
$l7 = $l7;
$l11 = ($l1 + 12) & 0xFFFFFFFF;
$l12 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l7;
$l11 = $l11;
$t6 = $l11; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$l9 = ($l7 + $l12) & 0xFFFFFFFF;
$t7 = ($l9 < $l7);
if ($t7) { break 2; }
$l13 = ($l13 + 4294967288) & 0xFFFFFFFF;
$l7 = $l13;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l12 = $l9;
$l9 = $l9;
$t8 = ($l13 === 0);
if ($t8) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1903::f1903(1116736, 53, 1116792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 8; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = 4294967296; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
break 2;
} while (false);
$l14 = $l9;
C114::f114(($l5 + 20) & 0xFFFFFFFF, $l14, 0, 1, 1);
$t13 = $l5 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l9 = unpack('V', $__astroPHP_M, $t13)[1];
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
do {
do {
do {
$t14 = $l5 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 1);
if ($t15) { break 1; }
$l7 = ($l1 + $l6) & 0xFFFFFFFF;
$l11 = ($l1 + 8) & 0xFFFFFFFF;
$t16 = $l5 + 16; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 28; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 12; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 8; $t22 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C1782::f1782(($l5 + 8) & 0xFFFFFFFF, $l10, ($l10 + $l8) & 0xFFFFFFFF);
$t23 = $l5 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l9 = unpack('V', $__astroPHP_M, $t23)[1];
$l13 = ($l14 - $l9) & 0xFFFFFFFF;
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l9 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l9) & 0xFFFFFFFF;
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
do {
do {
$t25 = $l4;
if ($t25 === 0) { break 5; } elseif ($t25 === 1) { break 4; } elseif ($t25 === 2) { break 3; } elseif ($t25 === 3) { break 2; } elseif ($t25 === 4) { break 1; } else { break 6; }
} while (false);
$t26 = ($l2 !== 1);
if ($t26) { break 10; }
$l9 = $l13;
break 24;
} while (false);
$t27 = ($l2 !== 1);
if ($t27) { break 8; }
$l9 = $l13;
break 23;
} while (false);
$t28 = ($l2 !== 1);
if ($t28) { break 6; }
$l9 = $l13;
break 22;
} while (false);
$t29 = ($l2 !== 1);
if ($t29) { break 4; }
$l9 = $l13;
break 21;
} while (false);
$t30 = ($l2 !== 1);
if ($t30) { break 2; }
$l9 = $l13;
break 20;
} while (false);
$t31 = ($l2 !== 1);
if ($t31) { break 6; }
$l9 = $l13;
break 19;
} while (false);
$l11 = $l11;
$l13 = $l13;
$l12 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$t32 = (($l11 + 4) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l9 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l11; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = unpack('V', $__astroPHP_M, $t33)[1];
$l12 = $l12;
C1758::f1758($l12, 0, $l3, 0, 1116720);
$l13 = $l13;
$t34 = ($l13 < $l9);
if ($t34) { break 8; }
C1758::f1758($l12, $l9, $l4, $l9, 1116720);
$l4 = ($l11 + 8) & 0xFFFFFFFF;
$l11 = $l4;
$l2 = ($l13 - $l9) & 0xFFFFFFFF;
$l13 = $l2;
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
$l9 = $l2;
$t35 = ($l4 !== $l7);
if ($t35) { continue 1; }
break 19;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l13 = $l13;
$l11 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l11;
$l12 = $l12;
$l13 = $l13;
$t36 = ($l13 === 0);
if ($t36) { break 8; }
$t37 = (($l12 + 4) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
C1758::f1758($l9, 1, $l3, 1, 1116720);
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t39 = ($l13 < $l11);
if ($t39) { break 9; }
$l2 = ($l9 + 1) & 0xFFFFFFFF;
C1758::f1758($l2, $l11, $l4, $l11, 1116720);
$l13 = ($l13 - $l11) & 0xFFFFFFFF;
$l9 = $l13;
$l4 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l4;
$l13 = $l13;
$l11 = ($l2 + $l11) & 0xFFFFFFFF;
$t40 = ($l4 === $l7);
if ($t40) { break 18; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l13 = $l13;
$l11 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l11;
$l12 = $l12;
$l13 = $l13;
$t41 = ($l13 <= 1);
if ($t41) { break 9; }
$t42 = (($l12 + 4) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l11 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
C1758::f1758($l9, 2, $l3, 2, 1116720);
$l13 = ($l13 + 4294967294) & 0xFFFFFFFF;
$t44 = ($l13 < $l11);
if ($t44) { break 10; }
$l2 = ($l9 + 2) & 0xFFFFFFFF;
C1758::f1758($l2, $l11, $l4, $l11, 1116720);
$l13 = ($l13 - $l11) & 0xFFFFFFFF;
$l9 = $l13;
$l4 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l4;
$l13 = $l13;
$l11 = ($l2 + $l11) & 0xFFFFFFFF;
$t45 = ($l4 === $l7);
if ($t45) { break 17; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l13 = $l13;
$l11 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l11;
$l12 = $l12;
$l13 = $l13;
$t46 = ($l13 <= 2);
if ($t46) { break 10; }
$t47 = (($l12 + 4) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l11 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
C1758::f1758($l9, 3, $l3, 3, 1116720);
$l13 = ($l13 + 4294967293) & 0xFFFFFFFF;
$t49 = ($l13 < $l11);
if ($t49) { break 11; }
$l2 = ($l9 + 3) & 0xFFFFFFFF;
C1758::f1758($l2, $l11, $l4, $l11, 1116720);
$l13 = ($l13 - $l11) & 0xFFFFFFFF;
$l9 = $l13;
$l4 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l4;
$l13 = $l13;
$l11 = ($l2 + $l11) & 0xFFFFFFFF;
$t50 = ($l4 === $l7);
if ($t50) { break 16; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l13 = $l13;
$l11 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l11;
$l12 = $l12;
$l13 = $l13;
$t51 = ($l13 <= 3);
if ($t51) { break 11; }
$t52 = (($l12 + 4) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l11 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l4 = unpack('V', $__astroPHP_M, $t53)[1];
C1758::f1758($l9, 4, $l3, 4, 1116720);
$l13 = ($l13 + 4294967292) & 0xFFFFFFFF;
$t54 = ($l13 < $l11);
if ($t54) { break 12; }
$l2 = ($l9 + 4) & 0xFFFFFFFF;
C1758::f1758($l2, $l11, $l4, $l11, 1116720);
$l13 = ($l13 - $l11) & 0xFFFFFFFF;
$l9 = $l13;
$l4 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l4;
$l13 = $l13;
$l11 = ($l2 + $l11) & 0xFFFFFFFF;
$t55 = ($l4 === $l7);
if ($t55) { break 15; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l13 = $l13;
$l11 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l11;
$l12 = $l12;
$l13 = $l13;
$t56 = ($l13 < $l4);
if ($t56) { break 12; }
$t57 = (($l12 + 4) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l11 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l2 = unpack('V', $__astroPHP_M, $t58)[1];
C1758::f1758($l9, $l4, $l3, $l4, 1116720);
$l13 = ($l13 - $l4) & 0xFFFFFFFF;
$t59 = ($l13 < $l11);
if ($t59) { break 13; }
$l1 = ($l9 + $l4) & 0xFFFFFFFF;
C1758::f1758($l1, $l11, $l2, $l11, 1116720);
$l13 = ($l13 - $l11) & 0xFFFFFFFF;
$l9 = $l13;
$l2 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l2;
$l13 = $l13;
$l11 = ($l1 + $l11) & 0xFFFFFFFF;
$t60 = ($l2 === $l7);
if ($t60) { break 14; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = $l5 + 28; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
C1851::f1851($l9, unpack('V', $__astroPHP_M, $t61)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1116824, 19, 1116720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t62 = $l5 + 8; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l0 + 8; $t66 = ($l14 - $l9) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
