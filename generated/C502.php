<?php
namespace AstroPHP\Internal\Generated;
final class C502 {
public static function f502($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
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
$t0 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 4; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 11; } elseif ($t0 === 4) { break 3; } else { break 1; }
} while (false);
C1867::f1867(1078912, 40, 1096016);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t1 = ($l2 > 2);
if ($t1) { break 1; }
$l3 = (int)(($l2 === 2));
break 2;
} while (false);
$t2 = $l1 + 2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t2])))) > __s32(4294967231)));
} while (false);
$l3 = $l3;
$t3 = ($l3 === 0);
if ($t3) { break 15; }
$l6 = ($l1 + 2) & 0xFFFFFFFF;
$l1 = ($l3) ? $l6 : 0;
$l3 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t4 = $l4;
if ($t4) { break 8; }
$t5 = ($l3 > 64);
if ($t5) { break 4; }
$t6 = $l3;
if ($t6) { break 3; }
$l9 = 0.0;
break 21;
} while (false);
do {
do {
$t7 = ($l2 > 2);
if ($t7) { break 1; }
$l3 = (int)(($l2 === 2));
break 2;
} while (false);
$t8 = $l1 + 2; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t8])))) > __s32(4294967231)));
} while (false);
$l3 = $l3;
$t9 = ($l3 === 0);
if ($t9) { break 13; }
$l6 = ($l1 + 2) & 0xFFFFFFFF;
$l7 = ($l3) ? $l6 : 0;
$l3 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t10 = $l4;
if ($t10) { break 10; }
$t11 = ($l3 > 16);
if ($t11) { break 11; }
$t12 = $l3;
if ($t12) { break 9; }
$l9 = 0.0;
break 20;
} while (false);
do {
$t13 = $l4;
if ($t13) { break 1; }
do {
do {
do {
do {
$t14 = ($l2 > 19);
if ($t14) { break 1; }
do {
$t15 = $l2;
if ($t15) { break 1; }
$l9 = 0.0;
break 25;
} while (false);
$l6 = $l2 & 3;
$t16 = ($l2 >= 4);
if ($t16) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
$t17 = C937::f937($l1, $l2);
$l9 = $t17;
break 23;
} while (false);
$l3 = $l2 & 28;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = $l2;
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (($l2 + 1) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (($l2 + 2) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (($l2 + 3) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l11 = __add64((__mul64((__add64((__mul64((__add64((__mul64((__add64((__mul64($l10, 10)), ((ord($__astroPHP_M[$t18])) & 15))), 10)), ((ord($__astroPHP_M[$t19])) & 15))), 10)), ((ord($__astroPHP_M[$t20])) & 15))), 10)), ((ord($__astroPHP_M[$t21])) & 15));
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t22 = $l1;
if ($t22) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t23 = ($l6 === 0);
if ($t23) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l3 = $l3;
$t24 = $l3; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l11 = __add64((__mul64($l10, 10)), ((ord($__astroPHP_M[$t24])) & 15));
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t25 = $l1;
if ($t25) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
break 20;
} while (false);
do {
do {
do {
do {
$t26 = ($l2 > 19);
if ($t26) { break 1; }
do {
$t27 = $l2;
if ($t27) { break 1; }
$l9 = 0.0;
break 24;
} while (false);
$l6 = $l2 & 3;
$t28 = ($l2 >= 4);
if ($t28) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
C417::f417(($l5 + 20) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
C1591::f1591(($l5 + 8) & 0xFFFFFFFF, ($l5 + 20) & 0xFFFFFFFF);
$t29 = $l5 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l5 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = C937::f937(unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1]);
$l9 = $t31;
C307::f307(($l5 + 20) & 0xFFFFFFFF);
$l9 = $l9;
break 22;
} while (false);
$l3 = $l2 & 28;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l10 = $l10;
$l2 = $l2;
$t32 = $l2; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = $l10;
$t34 = __mul64($l10, 10);
$l10 = ord($__astroPHP_M[$t32]);
$l10 = (($l10 === 95)) ? $t33 : (__add64($t34, ($l10 & 15)));
$t35 = (($l2 + 1) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = $l10;
$t37 = __mul64($l10, 10);
$l10 = ord($__astroPHP_M[$t35]);
$l10 = (($l10 === 95)) ? $t36 : (__add64($t37, ($l10 & 15)));
$t38 = (($l2 + 2) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = $l10;
$t40 = __mul64($l10, 10);
$l10 = ord($__astroPHP_M[$t38]);
$l10 = (($l10 === 95)) ? $t39 : (__add64($t40, ($l10 & 15)));
$t41 = (($l2 + 3) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = $l10;
$t43 = __mul64($l10, 10);
$l10 = ord($__astroPHP_M[$t41]);
$l11 = (($l10 === 95)) ? $t42 : (__add64($t43, ($l10 & 15)));
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t44 = $l1;
if ($t44) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t45 = ($l6 === 0);
if ($t45) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l10 = $l10;
$l3 = $l3;
$t46 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = $l10;
$t48 = __mul64($l10, 10);
$l10 = ord($__astroPHP_M[$t46]);
$l11 = (($l10 === 95)) ? $t47 : (__add64($t48, ($l10 & 15)));
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t49 = $l1;
if ($t49) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
break 19;
} while (false);
$l6 = $l3 & 3;
$t50 = ((($l2 + 4294967293) & 0xFFFFFFFF) >= 3);
if ($t50) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
$t51 = C936::f936($l6, $l3);
$l9 = $t51;
break 17;
} while (false);
$l3 = $l3 & 124;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = $l2;
$t52 = $l2; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = (($l2 + 1) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = (($l2 + 2) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = (($l2 + 3) & 0xFFFFFFFF); if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$l11 = ((((($l10 << (2 & 63)) | (((ord($__astroPHP_M[$t52])) << (1 & 63)) & 2)) | ((ord($__astroPHP_M[$t53])) & 1)) << (2 & 63)) | (((ord($__astroPHP_M[$t54])) << (1 & 63)) & 2)) | ((ord($__astroPHP_M[$t55])) & 1);
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t56 = $l1;
if ($t56) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t57 = ($l6 === 0);
if ($t57) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l3 = $l3;
$t58 = $l3; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l11 = ($l10 << (1 & 63)) | ((ord($__astroPHP_M[$t58])) & 1);
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t59 = $l1;
if ($t59) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
break 14;
} while (false);
do {
do {
do {
do {
$t60 = ($l3 > 64);
if ($t60) { break 1; }
do {
$t61 = $l3;
if ($t61) { break 1; }
$l9 = 0.0;
break 18;
} while (false);
$l6 = $l3 & 3;
$t62 = ((($l2 + 4294967293) & 0xFFFFFFFF) >= 3);
if ($t62) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
$t63 = C940::f940($l6, $l3);
$l9 = $t63;
break 16;
} while (false);
$l3 = $l3 & 124;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l10 = $l10;
$l2 = $l2;
$t64 = $l2; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = $l10;
$t66 = $l10 << (1 & 63);
$l10 = ord($__astroPHP_M[$t64]);
$l10 = (($l10 === 95)) ? $t65 : ($t66 | ($l10 & 1));
$t67 = (($l2 + 1) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$t68 = $l10;
$t69 = $l10 << (1 & 63);
$l10 = ord($__astroPHP_M[$t67]);
$l10 = (($l10 === 95)) ? $t68 : ($t69 | ($l10 & 1));
$t70 = (($l2 + 2) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$t71 = $l10;
$t72 = $l10 << (1 & 63);
$l10 = ord($__astroPHP_M[$t70]);
$l10 = (($l10 === 95)) ? $t71 : ($t72 | ($l10 & 1));
$t73 = (($l2 + 3) & 0xFFFFFFFF); if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$t74 = $l10;
$t75 = $l10 << (1 & 63);
$l10 = ord($__astroPHP_M[$t73]);
$l11 = (($l10 === 95)) ? $t74 : ($t75 | ($l10 & 1));
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t76 = $l1;
if ($t76) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t77 = ($l6 === 0);
if ($t77) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l10 = $l10;
$l3 = $l3;
$t78 = $l3; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = $l10;
$t80 = $l10 << (1 & 63);
$l10 = ord($__astroPHP_M[$t78]);
$l11 = (($l10 === 95)) ? $t79 : ($t80 | ($l10 & 1));
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t81 = $l1;
if ($t81) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
break 13;
} while (false);
do {
$t82 = ($l2 > 1);
if ($t82) { break 1; }
C1881::f1881(1, $l2, 1095968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = $l1 + 1; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$l3 = ord($__astroPHP_M[$t83]);
$t84 = (($l3 | 32) === 111);
if ($t84) { break 10; }
$t85 = (__s32((__s8_32($l3 & 255))) <= __s32(4294967231));
if ($t85) { break 4; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
break 11;
} while (false);
$l12 = 0;
$l1 = $l6;
do {
do {
$t86 = ($l2 === 3);
if ($t86) { break 1; }
$l8 = $l2 & 1;
$l3 = $l3 & 30;
$l10 = 0;
$l2 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = $l2;
$t87 = $l2; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$l4 = ord($__astroPHP_M[$t87]);
$l6 = $l4 & 15;
$t88 = (($l2 + 1) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$t89 = ($l10 << (8 & 63)) | ((((($l4 < 65)) ? $l6 : (($l6 + 9) & 0xFFFFFFFF))) << (4 & 63));
$l4 = ord($__astroPHP_M[$t88]);
$l6 = $l4 & 15;
$l11 = $t89 | (((($l4 < 65)) ? $l6 : (($l6 + 9) & 0xFFFFFFFF)));
$l10 = $l11;
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$l2 = $l4;
$t90 = $l1;
if ($t90) { continue 1; }
break;
}
$l12 = $l11;
$l1 = $l4;
$l10 = $l11;
$t91 = ($l8 === 0);
if ($t91) { break 2; }
} while (false);
$t92 = $l1; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$l2 = ord($__astroPHP_M[$t92]);
$l3 = $l2 & 15;
$l10 = ($l12 << (4 & 63)) | (((($l2 < 65)) ? $l3 : (($l3 + 9) & 0xFFFFFFFF)));
} while (false);
$l9 = __u64tof($l10);
break 11;
} while (false);
do {
do {
$t93 = ($l3 > 16);
if ($t93) { break 1; }
do {
$t94 = $l3;
if ($t94) { break 1; }
$l9 = 0.0;
break 13;
} while (false);
$t95 = ($l2 !== 3);
if ($t95) { break 2; }
$l12 = 0;
$l2 = $l6;
break 8;
} while (false);
$t96 = C938::f938($l6, $l3);
$l9 = $t96;
break 11;
} while (false);
$l1 = ($l7 + $l3) & 0xFFFFFFFF;
$l8 = $l2 & 1;
$l4 = $l3 & 30;
$l3 = ($l7 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l3 = $l3;
$l4 = $l4;
do {
do {
$t97 = $l6; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$l2 = ord($__astroPHP_M[$t97]);
$t98 = ($l2 !== 95);
if ($t98) { break 1; }
$l10 = $l10;
break 2;
} while (false);
$l6 = $l2 & 15;
$l10 = ($l10 << (4 & 63)) | (((($l2 < 65)) ? $l6 : (($l6 + 9) & 0xFFFFFFFF)));
} while (false);
$l10 = $l10;
$l2 = ($l3 + ((int)(($l3 !== $l1)))) & 0xFFFFFFFF;
do {
do {
$t99 = $l3; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$l3 = ord($__astroPHP_M[$t99]);
$t100 = ($l3 !== 95);
if ($t100) { break 1; }
$l10 = $l10;
break 2;
} while (false);
$l6 = $l3 & 15;
$l10 = ($l10 << (4 & 63)) | (((($l3 < 65)) ? $l6 : (($l6 + 9) & 0xFFFFFFFF)));
} while (false);
$l7 = ($l4 + 4294967294) & 0xFFFFFFFF;
$l4 = $l7;
$l3 = ($l2 + ((int)(($l2 !== $l1)))) & 0xFFFFFFFF;
$l11 = $l10;
$l10 = $l11;
$l6 = $l2;
$t101 = ($l7 === 0);
if ($t101) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = C934::f934($l6, $l3);
$l9 = $t102;
break 9;
} while (false);
C1898::f1898($l1, $l2, 1, $l2, 1095984);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l1, $l2, 2, $l2, 1096000);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l1, $l2, 2, $l2, 1095952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l11;
$l2 = $l2;
$l10 = $l11;
$t103 = ($l8 === 0);
if ($t103) { break 2; }
} while (false);
$l10 = $l12;
do {
$t104 = $l2; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$l2 = ord($__astroPHP_M[$t104]);
$t105 = ($l2 !== 95);
if ($t105) { break 1; }
$l10 = $l10;
break 2;
} while (false);
$l3 = $l2 & 15;
$l10 = ($l10 << (4 & 63)) | (((($l2 < 65)) ? $l3 : (($l3 + 9) & 0xFFFFFFFF)));
} while (false);
$l9 = __u64tof($l10);
break 3;
} while (false);
$l3 = ($l1 + 2) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967294) & 0xFFFFFFFF;
} while (false);
$l2 = $l2;
$l1 = $l3;
do {
$t106 = $l4;
if ($t106) { break 1; }
do {
do {
do {
do {
$t107 = ($l2 > 21);
if ($t107) { break 1; }
do {
$t108 = $l2;
if ($t108) { break 1; }
$l9 = 0.0;
break 7;
} while (false);
$l6 = $l2 & 3;
$t109 = ($l2 >= 4);
if ($t109) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
$t110 = C935::f935($l1, $l2);
$l9 = $t110;
break 5;
} while (false);
$l3 = $l2 & 28;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l2 = $l2;
$t111 = $l2; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$t112 = (($l2 + 1) & 0xFFFFFFFF); if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$t113 = (($l2 + 2) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = (($l2 + 3) & 0xFFFFFFFF); if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$l11 = ((((($l10 << (6 & 63)) | (((ord($__astroPHP_M[$t111])) << (3 & 63)) & 56)) | ((ord($__astroPHP_M[$t112])) & 7)) << (6 & 63)) | (((ord($__astroPHP_M[$t113])) << (3 & 63)) & 56)) | ((ord($__astroPHP_M[$t114])) & 7);
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t115 = $l1;
if ($t115) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t116 = ($l6 === 0);
if ($t116) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l3 = $l3;
$t117 = $l3; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$l11 = ($l10 << (3 & 63)) | ((ord($__astroPHP_M[$t117])) & 7);
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t118 = $l1;
if ($t118) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
break 2;
} while (false);
do {
do {
do {
do {
$t119 = ($l2 > 21);
if ($t119) { break 1; }
do {
$t120 = $l2;
if ($t120) { break 1; }
$l9 = 0.0;
break 6;
} while (false);
$l6 = $l2 & 3;
$t121 = ($l2 >= 4);
if ($t121) { break 2; }
$l10 = 0;
$l3 = $l1;
break 3;
} while (false);
$t122 = C939::f939($l1, $l2);
$l9 = $t122;
break 4;
} while (false);
$l3 = $l2 & 28;
$l10 = 0;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l1;
$l10 = $l10;
$l2 = $l2;
$t123 = $l2; if ($t123 < 0 || $t123 + 1 > $__astroPHP_N) __oob($t123);
$t124 = $l10;
$t125 = $l10 << (3 & 63);
$l10 = ord($__astroPHP_M[$t123]);
$l10 = (($l10 === 95)) ? $t124 : ($t125 | ($l10 & 7));
$t126 = (($l2 + 1) & 0xFFFFFFFF); if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$t127 = $l10;
$t128 = $l10 << (3 & 63);
$l10 = ord($__astroPHP_M[$t126]);
$l10 = (($l10 === 95)) ? $t127 : ($t128 | ($l10 & 7));
$t129 = (($l2 + 2) & 0xFFFFFFFF); if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$t130 = $l10;
$t131 = $l10 << (3 & 63);
$l10 = ord($__astroPHP_M[$t129]);
$l10 = (($l10 === 95)) ? $t130 : ($t131 | ($l10 & 7));
$t132 = (($l2 + 3) & 0xFFFFFFFF); if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$t133 = $l10;
$t134 = $l10 << (3 & 63);
$l10 = ord($__astroPHP_M[$t132]);
$l11 = (($l10 === 95)) ? $t133 : ($t134 | ($l10 & 7));
$l10 = $l11;
$l4 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l4;
$t135 = $l1;
if ($t135) { continue 1; }
break;
}
$l10 = $l11;
$l3 = $l4;
$l11 = $l11;
$t136 = ($l6 === 0);
if ($t136) { break 2; }
} while (false);
$l2 = $l6;
$l10 = $l10;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l1;
$l10 = $l10;
$l3 = $l3;
$t137 = $l3; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$t138 = $l10;
$t139 = $l10 << (3 & 63);
$l10 = ord($__astroPHP_M[$t137]);
$l11 = (($l10 === 95)) ? $t138 : ($t139 | ($l10 & 7));
$l10 = $l11;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$t140 = $l1;
if ($t140) { continue 1; }
break;
}
} while (false);
$l9 = __u64tof($l11);
} while (false);
$t141 = $l0; $t142 = 0; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l0 + 8; $t144 = $l9; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__stb($__astroPHP_M, $t143, pack('e', $t144));
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
