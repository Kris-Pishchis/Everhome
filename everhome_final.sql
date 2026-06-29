

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `client` (
  `id` int(10) UNSIGNED NOT NULL,
  `surname` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `patronymic` varchar(50) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mail` varchar(50) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `date_last_visit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `client`
--

INSERT INTO `client` (`id`, `surname`, `name`, `patronymic`, `login`, `password`, `mail`, `telephone`, `date_last_visit`) VALUES
(16, 'Пищальникова', 'Кристина', 'Сергеевна', 'Kris', '$2y$10$d7KftyKRqbxIBazzWFr6Y.ZxUUffmsRR.Nj0Lk8jF91xtP6V/LhSe', 'pochta@gmail.com', '+78005556767', '2026-06-25 09:30:53'),
(18, 'Чазов', 'Александр', 'Олегович', 'Sacha', '$2y$10$7JUuI.1QRkmONmXw6fdGkuZvmn/fb/v0Mi124l4EBlj32SFkgodHe', 'pochta@gmail.com', '+78005553535', '2026-06-22 17:24:56');

-- --------------------------------------------------------

--
-- Структура таблицы `deal`
--

CREATE TABLE `deal` (
  `id` int(10) UNSIGNED NOT NULL,
  `staff_id` int(10) UNSIGNED DEFAULT NULL,
  `type_deal_id` int(10) UNSIGNED NOT NULL,
  `home_id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `sum` decimal(10,2) NOT NULL,
  `commission_sum` decimal(10,2) DEFAULT NULL,
  `status_deal_id` int(10) UNSIGNED NOT NULL,
  `data` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `deal`
--

INSERT INTO `deal` (`id`, `staff_id`, `type_deal_id`, `home_id`, `client_id`, `sum`, `commission_sum`, `status_deal_id`, `data`) VALUES
(51, 1, 1, 27, 16, '1231243.00', '160061.59', 6, '2026-06-20 10:00:59'),
(52, NULL, 1, 26, 16, '1234456.00', NULL, 1, '2026-06-22 17:09:06'),
(53, NULL, 1, 25, 16, '1231414.00', NULL, 1, '2026-06-22 17:09:12'),
(54, NULL, 1, 24, 16, '123123.00', NULL, 1, '2026-06-22 17:09:19'),
(55, 1, 1, 33, 16, '1.00', '0.13', 5, '2026-06-22 17:20:44'),
(56, 1, 2, 33, 18, '1.00', NULL, 6, '2026-06-22 17:26:02');

--
-- Триггеры `deal`
--
DELIMITER $$
CREATE TRIGGER `Calculation_commission_amount` BEFORE UPDATE ON `deal` FOR EACH ROW BEGIN
    DECLARE staff_percent DECIMAL(5,2);

    IF (OLD.staff_id IS NULL AND NEW.staff_id IS NOT NULL) OR (OLD.staff_id <> NEW.staff_id) THEN
        
        SELECT commission_percentage INTO staff_percent 
        FROM staff 
        WHERE id = NEW.staff_id;

        IF staff_percent IS NOT NULL THEN
            SET NEW.commission_sum = NEW.sum * (staff_percent / 100);
        ELSE
            SET NEW.commission_sum = 0.00;
        END IF;
        
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `home`
--

CREATE TABLE `home` (
  `id` int(10) UNSIGNED NOT NULL,
  `number_object` int(11) NOT NULL,
  `street_id` int(10) UNSIGNED NOT NULL,
  `type_home_id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `square_object` decimal(10,2) DEFAULT NULL,
  `count_room` int(11) DEFAULT NULL,
  `discription` varchar(255) NOT NULL,
  `count_floor` int(11) DEFAULT NULL,
  `square_land` decimal(10,2) DEFAULT NULL,
  `floor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `home`
--

INSERT INTO `home` (`id`, `number_object`, `street_id`, `type_home_id`, `client_id`, `square_object`, `count_room`, `discription`, `count_floor`, `square_land`, `floor`) VALUES
(24, 24, 1, 9, 16, NULL, NULL, 'цупус', NULL, '234.00', NULL),
(25, 353425, 7, 6, 16, '12.00', 2, 'evertvryetvbr', 3, NULL, 1),
(26, 132, 1, 6, 16, '143.00', 3, 'Макар мега крутой', 5, NULL, 1),
(27, 55, 1, 9, 16, NULL, NULL, 'Хороший участок', NULL, '6.00', NULL),
(31, 14, 1, 7, 18, '142.00', 7, 'Хороший загородный дом, с видом на реку', 2, '213.00', NULL),
(33, 51, 1, 8, 16, '99.00', NULL, 'дима', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `imge`
--

CREATE TABLE `imge` (
  `id` int(10) UNSIGNED NOT NULL,
  `link` varchar(255) NOT NULL,
  `home_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `imge`
--

INSERT INTO `imge` (`id`, `link`, `home_id`) VALUES
(36, 'uploads/home_25_6a34663bcc0679.32549054.jpg', 25),
(37, 'uploads/home_26_6a353c6b10cdc6.26949253.jpg', 26),
(38, 'uploads/home_27_6a35445128d811.17174410.jpg', 27),
(39, 'uploads/home_31_6a359af6132a20.03293290.jpg', 31),
(40, 'uploads/home_31_6a359af61436f3.04164583.jpg', 31),
(42, 'uploads/home_33_6a3928770b4451.85680046.jpg', 33);

-- --------------------------------------------------------

--
-- Структура таблицы `role_staff`
--

CREATE TABLE `role_staff` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Роль сотрудника';

--
-- Дамп данных таблицы `role_staff`
--

INSERT INTO `role_staff` (`id`, `name`) VALUES
(1, 'администратор'),
(2, 'агент');

-- --------------------------------------------------------

--
-- Структура таблицы `staff`
--

CREATE TABLE `staff` (
  `id` int(10) UNSIGNED NOT NULL,
  `surname` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `patronymic` varchar(50) DEFAULT NULL,
  `commission_percentage` decimal(4,2) DEFAULT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `date_last_visit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `staff`
--

INSERT INTO `staff` (`id`, `surname`, `name`, `patronymic`, `commission_percentage`, `role_id`, `login`, `password`, `mail`, `telephone`, `date_last_visit`) VALUES
(1, 'Туров', 'Дмитрий', 'Эдуадович', '13.00', 2, 'dima', '$2y$10$6nbFMbgBUTbTb/8SgNASe.61ZWwdPNYUJ2x5m5oWsCytjPb0JmIWC', 'dima@gmail.com', '88005553535', '2026-06-25 09:05:50'),
(3, 'Евсеев', 'Макар', 'Сергеевич', '13.00', 1, 'makar', '$2y$10$zCii.LXaJ6.xvNzURMEyOOHpqRgrS7VHlGvYQ4svJPzbvbxnGLsrq', 'makar@gmail.com', '89008888080', '2026-06-25 09:06:50'),
(4, 'Борисов', 'Максим', 'Александрович', '5.00', 2, 'maksim', '$2y$10$Fom7d11a/FxLVuh7eBVtleOjYOb7uNJvH3T7GyJ/jml7KBCox0CRO', 'maksim@gmail.com', '88005553535', NULL),
(5, 'Жатько', 'Даниил', 'Васильевич', '13.00', 2, 'danilil', '$2y$10$ufchJI5F/zdLaIu2LxPQ7.SVoGa8SbD8JUHq92LgE1cYf6tHEeqHu', 'danil@gmail.com', '+7 (900) 666 66 66', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `status_deal`
--

CREATE TABLE `status_deal` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `status_deal`
--

INSERT INTO `status_deal` (`id`, `name`) VALUES
(1, 'Отправлена'),
(2, 'В обработке'),
(4, 'Отклонена'),
(5, 'Продано'),
(6, 'Одобрена');

-- --------------------------------------------------------

--
-- Структура таблицы `street`
--

CREATE TABLE `street` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `street`
--

INSERT INTO `street` (`id`, `name`) VALUES
(1, 'Ленина'),
(2, 'Советская'),
(5, 'Сибирская'),
(6, 'Петропавловская'),
(7, 'Пермская'),
(8, 'Куйбышева'),
(9, 'Карпинского'),
(10, '9 мая');

-- --------------------------------------------------------

--
-- Структура таблицы `type_deal`
--

CREATE TABLE `type_deal` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `type_deal`
--

INSERT INTO `type_deal` (`id`, `name`) VALUES
(1, 'Продажа'),
(2, 'Покупка');

-- --------------------------------------------------------

--
-- Структура таблицы `type_home`
--

CREATE TABLE `type_home` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `type_home`
--

INSERT INTO `type_home` (`id`, `name`) VALUES
(6, 'Квартиры и студии'),
(7, 'Дома, дачи, коттеджи'),
(8, 'Коммерческая недвижимость'),
(9, 'Земельные участки');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `deal`
--
ALTER TABLE `deal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `type_deal_id` (`type_deal_id`),
  ADD KEY `home_id` (`home_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `status_deal_id` (`status_deal_id`);

--
-- Индексы таблицы `home`
--
ALTER TABLE `home`
  ADD PRIMARY KEY (`id`),
  ADD KEY `street_id` (`street_id`),
  ADD KEY `type_home_id` (`type_home_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Индексы таблицы `imge`
--
ALTER TABLE `imge`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_id` (`home_id`);

--
-- Индексы таблицы `role_staff`
--
ALTER TABLE `role_staff`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- Индексы таблицы `status_deal`
--
ALTER TABLE `status_deal`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `street`
--
ALTER TABLE `street`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `type_deal`
--
ALTER TABLE `type_deal`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `type_home`
--
ALTER TABLE `type_home`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `client`
--
ALTER TABLE `client`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `deal`
--
ALTER TABLE `deal`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT для таблицы `home`
--
ALTER TABLE `home`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT для таблицы `imge`
--
ALTER TABLE `imge`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблицы `role_staff`
--
ALTER TABLE `role_staff`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `status_deal`
--
ALTER TABLE `status_deal`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `street`
--
ALTER TABLE `street`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `type_deal`
--
ALTER TABLE `type_deal`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `type_home`
--
ALTER TABLE `type_home`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `deal`
--
ALTER TABLE `deal`
  ADD CONSTRAINT `deal_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deal_ibfk_2` FOREIGN KEY (`home_id`) REFERENCES `home` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deal_ibfk_3` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deal_ibfk_4` FOREIGN KEY (`status_deal_id`) REFERENCES `status_deal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deal_ibfk_5` FOREIGN KEY (`type_deal_id`) REFERENCES `type_deal` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `home`
--
ALTER TABLE `home`
  ADD CONSTRAINT `home_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `home_ibfk_2` FOREIGN KEY (`street_id`) REFERENCES `street` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `home_ibfk_3` FOREIGN KEY (`type_home_id`) REFERENCES `type_home` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `imge`
--
ALTER TABLE `imge`
  ADD CONSTRAINT `imge_ibfk_1` FOREIGN KEY (`home_id`) REFERENCES `home` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role_staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;
