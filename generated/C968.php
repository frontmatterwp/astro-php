<?php
namespace AstroPHP\Internal\Generated;
final class C968 {
public static function f968($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$l19 = 0;
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 2; }
do {
$t4 = $l6;
if ($t4) { break 1; }
$l8 = 1;
$l9 = 0;
break 5;
} while (false);
do {
$t5 = ($l6 <= $l4);
if ($t5) { break 1; }
$l8 = 0;
break 4;
} while (false);
$l10 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l11 = unpack('V', $__astroPHP_M, $t6)[1];
$l12 = ($l3 + $l11) & 0xFFFFFFFF;
$l13 = ($l5 + $l11) & 0xFFFFFFFF;
$l14 = ($l6 - $l11) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l19 = unpack('P', $__astroPHP_M, $t7)[1];
$l15 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
$l16 = $l15;
$l8 = ($l16 + $l10) & 0xFFFFFFFF;
$t8 = ($l8 >= $l4);
if ($t8) { break 1; }
$l9 = $l6;
$t9 = (($l3 + $l8) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((__shru64($l19, (ord($__astroPHP_M[$t9])))) & 1) === 0);
if ($t10) { break 5; }
$l9 = $l13;
$l15 = $l14;
$l17 = $l16;
$l8 = $l11;
do {
$t11 = ($l6 <= $l11);
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l15 = $l15;
$l9 = $l9;
$l8 = $l17;
$t12 = ((($l11 + $l8) & 0xFFFFFFFF) >= $l4);
if ($t12) { break 4; }
$t13 = $l9; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (($l12 + $l8) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t13])) !== (ord($__astroPHP_M[$t14])));
if ($t15) { break 5; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l1 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l15 = $l1;
$l17 = ($l8 + 1) & 0xFFFFFFFF;
$t16 = $l1;
if ($t16) { continue 1; }
break;
}
$l8 = $l11;
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l8 = $l8;
$t17 = $l8;
if ($t17) { break 1; }
$l8 = 1;
$l9 = $l16;
break 14;
} while (false);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t18 = ($l9 >= $l6);
if ($t18) { break 6; }
$l15 = ($l9 + $l16) & 0xFFFFFFFF;
$t19 = ($l15 >= $l4);
if ($t19) { break 2; }
$l8 = ($l8 - ((int)(($l8 !== 0)))) & 0xFFFFFFFF;
$t20 = (($l5 + $l9) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (($l3 + $l15) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t20])) === (ord($__astroPHP_M[$t21])));
if ($t22) { continue 1; }
break;
}
$l9 = $l7;
break 6;
} while (false);
C1881::f1881($l15, $l4, 1104796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l8, $l4, 1104748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l16 + $l11) & 0xFFFFFFFF;
C1881::f1881((($l4 > $l8)) ? $l4 : $l8, $l4, 1104764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
C1881::f1881($l9, $l6, 1104780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l9 + $l16) & 0xFFFFFFFF;
} while (false);
$l17 = $l8;
$l15 = $l17;
$l8 = 0;
$t23 = ((($l17 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t23) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t24 = ($l6 <= $l4);
if ($t24) { break 1; }
$l8 = 0;
break 3;
} while (false);
$l17 = ($l3 + $l6) & 0xFFFFFFFF;
$l16 = ($l3 + $l4) & 0xFFFFFFFF;
$l15 = 0;
do {
$t25 = ($l6 === 0);
if ($t25) { break 1; }
$l8 = $l3;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$t26 = $l8; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l4 = ((($l4 << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t26]))) & 0xFFFFFFFF;
$l15 = $l4;
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$l8 = $l9;
$l4 = $l4;
$t27 = ($l9 < $l17);
if ($t27) { continue 1; }
break;
}
} while (false);
$l16 = ($l16 - $l6) & 0xFFFFFFFF;
$t28 = $l1 + 44; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l11 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 40; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$l9 = 0;
$l15 = $l15;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l9;
$l8 = ($l3 + $l4) & 0xFFFFFFFF;
do {
$l15 = $l15;
$t30 = ($l1 !== $l15);
if ($t30) { break 1; }
$t31 = C963::f963($l8, $l5, $l6);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$l8 = 1;
$l9 = $l4;
break 5;
} while (false);
do {
$t33 = ($l8 < $l16);
if ($t33) { break 1; }
$l8 = 0;
break 4;
} while (false);
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$t34 = $l8; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (($l17 + $l4) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l15 = ((((($l15 - (__mul32($l11, (ord($__astroPHP_M[$t34]))))) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t35]))) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t36 = $l6;
if ($t36) { break 1; }
$l8 = 1;
$l9 = 0;
break 3;
} while (false);
do {
$t37 = ($l6 <= $l4);
if ($t37) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l13 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l6 - $l7) & 0xFFFFFFFF;
$t38 = $l1 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l12 = unpack('V', $__astroPHP_M, $t38)[1];
$l18 = (1 - $l12) & 0xFFFFFFFF;
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l19 = unpack('P', $__astroPHP_M, $t39)[1];
$l8 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l9;
do {
do {
do {
do {
do {
do {
$l11 = $l8;
$l8 = ($l11 + $l13) & 0xFFFFFFFF;
$t40 = ($l8 >= $l4);
if ($t40) { break 1; }
$t41 = (($l3 + $l8) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((__shru64($l19, (ord($__astroPHP_M[$t41])))) & 1) === 0);
if ($t42) { break 2; }
$l10 = (($l12 > $l16)) ? $l12 : $l16;
$t43 = ($l6 <= $l10);
if ($t43) { break 4; }
$l8 = ($l11 + $l10) & 0xFFFFFFFF;
$l9 = ($l5 + $l10) & 0xFFFFFFFF;
$l15 = ($l6 - $l10) & 0xFFFFFFFF;
$l17 = ($l18 + $l10) & 0xFFFFFFFF;
break 3;
} while (false);
C1881::f1881($l8, $l4, 1104828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l8 = ($l11 + $l6) & 0xFFFFFFFF;
break 4;
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
$l15 = $l15;
$l9 = $l9;
$l8 = $l8;
$t44 = ($l8 >= $l4);
if ($t44) { break 2; }
do {
$t45 = $l9; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = (($l3 + $l8) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t45])) !== (ord($__astroPHP_M[$t46])));
if ($t47) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l1 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l15 = $l1;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$t48 = ($l1 === 0);
if ($t48) { break 4; }
continue 2;
} while (false);
break;
}
$l8 = 0;
$l15 = $l17;
break 3;
} while (false);
$l8 = ($l11 + $l10) & 0xFFFFFFFF;
C1881::f1881((($l4 > $l8)) ? $l4 : $l8, $l4, 1104844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t49 = ($l12 <= $l16);
if ($t49) { break 1; }
$l15 = ($l3 + $l11) & 0xFFFFFFFF;
$l8 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$t50 = ($l8 >= $l6);
if ($t50) { break 3; }
do {
do {
$l9 = ($l11 + $l8) & 0xFFFFFFFF;
$t51 = ($l9 >= $l4);
if ($t51) { break 1; }
$t52 = (($l5 + $l8) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = (($l15 + $l8) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t52])) === (ord($__astroPHP_M[$t53])));
if ($t54) { break 2; }
$l8 = $l14;
$l15 = $l7;
break 7;
} while (false);
C1881::f1881($l9, $l4, 1104876);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l9;
$t55 = ($l9 > $l16);
if ($t55) { continue 1; }
break;
}
} while (false);
$t56 = ($l16 >= $l6);
if ($t56) { break 2; }
do {
$l9 = ($l16 + $l11) & 0xFFFFFFFF;
$t57 = ($l9 >= $l4);
if ($t57) { break 1; }
$l8 = $l14;
$l15 = $l7;
$t58 = (($l5 + $l16) & 0xFFFFFFFF); if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = (($l3 + $l9) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t58])) !== (ord($__astroPHP_M[$t59])));
if ($t60) { break 4; }
$l8 = 1;
$l9 = $l11;
break 8;
} while (false);
C1881::f1881($l9, $l4, 1104908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l8, $l6, 1104860);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l16, $l6, 1104892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
$l8 = ($l15 + $l11) & 0xFFFFFFFF;
} while (false);
$l15 = $l8;
$l8 = $l15;
$l9 = $l9;
$t61 = ((($l15 + $l6) & 0xFFFFFFFF) <= $l4);
if ($t61) { continue 1; }
break;
}
$l8 = 0;
$l9 = $l11;
break 2;
} while (false);
} while (false);
$t62 = $l0 + 4; $t63 = $l9; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = $l8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
